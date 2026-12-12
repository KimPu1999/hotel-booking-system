<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use App\Support\PasswordPolicy;
use App\Services\AdminMfaService;

class AuthController extends Controller
{
    private function ok(string $message, mixed $data = [], int $status = 200): JsonResponse { return response()->json(['success'=>true,'message'=>$message,'data'=>$data,'meta'=>[]],$status); }
    private function fail(string $message, string $code, int $status, array $errors = []): JsonResponse { return response()->json(['success'=>false,'message'=>$message,'code'=>$code,'errors'=>$errors,'request_id'=>request()->header('X-Request-ID')],$status); }
    private function email(Request $request): string { return strtolower(trim((string)$request->input('email'))); }
    private function recordLoginAttempt(string $email, bool $successful): void { DB::table('login_attempts')->insert(['id'=>(string)str()->uuid(),'email'=>$email,'ip_address'=>request()->ip(),'successful'=>$successful,'attempted_at'=>now()]); }

    public function register(Request $request): JsonResponse
    {
        $data=$request->validate(['name'=>['required','string','max:120'],'email'=>['required','email:rfc','max:255','unique:users,email'],'password'=>PasswordPolicy::rules(),'terms_accepted'=>['accepted'],'phone'=>['nullable','string','max:30'],'locale'=>['nullable','in:en,my']]);
        $user=User::create(['name'=>trim($data['name']),'email'=>strtolower(trim($data['email'])),'password'=>Hash::make($data['password']),'phone'=>$data['phone']??null,'preferred_locale'=>$data['locale']??'en','status'=>'pending_verification','platform_role'=>'customer']);
        $user->sendEmailVerificationNotification();
        return $this->ok('Account created. Please verify your email.', ['user'=>['id'=>$user->id,'name'=>$user->name,'email'=>$user->email,'status'=>$user->status]], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data=$request->validate(['email'=>['required','email'],'password'=>['required','string'],'device_name'=>['nullable','string','max:120']]); $user=User::where('email',$this->email($request))->first();
        if(!$user || !Hash::check($data['password'],$user->password)) { $this->recordLoginAttempt($this->email($request),false); return $this->fail('Invalid credentials.','INVALID_CREDENTIALS',401); }
        if($user->status==='suspended') { $this->recordLoginAttempt($user->email,false); return $this->fail('This account is suspended.','ACCOUNT_SUSPENDED',403); }
        if($user->status==='disabled') { $this->recordLoginAttempt($user->email,false); return $this->fail('This account is disabled.','ACCOUNT_DISABLED',403); }
        if(!$user->hasVerifiedEmail()) { $this->recordLoginAttempt($user->email,false); return $this->fail('Please verify your email before continuing.','EMAIL_NOT_VERIFIED',403); }
        $this->recordLoginAttempt($user->email,true);
        $user->forceFill(['last_login_at'=>now(),'status'=>'active'])->save(); $token=$user->createToken($data['device_name']??'mobile',['customer'],now()->addDays(30))->plainTextToken;
        return $this->ok('Authentication successful',['user'=>$user,'token'=>$token]);
    }

    public function logout(Request $request): JsonResponse { $request->user()->currentAccessToken()?->delete(); return $this->ok('Logged out'); }
    public function logoutAll(Request $request): JsonResponse { $request->user()->tokens()->delete(); return $this->ok('Logged out from all devices'); }
    public function me(Request $request): JsonResponse { return $this->ok('Authenticated user',['user'=>$request->user()]); }
    public function changePassword(Request $request): JsonResponse { $data=$request->validate(['current_password'=>['required','string'],'password'=>PasswordPolicy::rules()]); $user=$request->user(); if(!Hash::check($data['current_password'],$user->password)) return $this->fail('Current password is incorrect.','INVALID_CREDENTIALS',422); if(Hash::check($data['password'],$user->password)) return $this->fail('Choose a different password.','VALIDATION_ERROR',422); $user->update(['password'=>Hash::make($data['password'])]); $user->tokens()->whereKeyNot($request->user()->currentAccessToken()?->id)->delete(); return $this->ok('Password changed'); }
    public function forgotPassword(Request $request): JsonResponse { $request->validate(['email'=>['required','email']]); Password::sendResetLink(['email'=>$this->email($request)]); return $this->ok('If an account exists for this email, password reset instructions have been sent.'); }
    public function resetPassword(Request $request): JsonResponse { $data=$request->validate(['email'=>['required','email'],'token'=>['required','string'],'password'=>PasswordPolicy::rules()]); $status=Password::reset(['email'=>$this->email($request),'password'=>$data['password'],'password_confirmation'=>$data['password_confirmation'],'token'=>$data['token']],function(User $user,string $password){$user->forceFill(['password'=>Hash::make($password),'remember_token'=>null])->save();$user->tokens()->delete();}); return $status===Password::PASSWORD_RESET?$this->ok('Password reset successful.'):$this->fail('The reset link is invalid or expired.','INVALID_RESET_TOKEN',422); }
    public function verifyEmail(Request $request,string $id,string $hash): JsonResponse { $user=User::findOrFail($id); abort_unless(hash_equals((string)$hash,sha1($user->getEmailForVerification())),403); if(!$user->hasVerifiedEmail()){$user->markEmailAsVerified();event(new Verified($user));} return $this->ok('Email verified.'); }
    public function resendVerification(Request $request): JsonResponse { $user=$request->user(); if(!$user->hasVerifiedEmail()) $user->sendEmailVerificationNotification(); return $this->ok('Verification email requested.'); }
    public function adminLogin(Request $request): JsonResponse { $data=$request->validate(['email'=>['required','email'],'password'=>['required','string']]); $email=$this->email($request); $recentFailures=DB::table('login_attempts')->where('email',$email)->where('successful',false)->where('attempted_at','>=',now()->subMinutes((int)config('admin.login_decay_minutes')))->count(); if($recentFailures >= (int)config('admin.login_max_attempts')) return $this->fail('Unable to authenticate with these details.','AUTHENTICATION_THROTTLED',429); $user=User::where('email',$email)->first(); if(!$user||!Hash::check($data['password'],$user->password)){ $this->recordLoginAttempt($email,false); return $this->fail('Invalid administrator credentials.','INVALID_CREDENTIALS',401); } if($user->platform_role==='customer') { $this->recordLoginAttempt($user->email,false); return $this->fail('Administrator access is not authorized.','FORBIDDEN',403); } if(in_array($user->status,['suspended','disabled'],true)) { $this->recordLoginAttempt($user->email,false); return $this->fail('Administrator account is not active.','ACCOUNT_INACTIVE',403); } $this->recordLoginAttempt($user->email,true); $request->session()->regenerate(); if(in_array($user->platform_role, config('admin.mfa_required_roles'), true) && ! $user->mfa_enabled_at) { auth()->login($user); $request->session()->put('admin_mfa_setup_user_id', $user->id); return $this->fail('MFA enrollment is required before administrator access is granted.','MFA_ENROLLMENT_REQUIRED',403); } if($user->mfa_enabled_at) { $request->session()->put('admin_mfa_pending_user_id', $user->id); return response()->json(['success'=>false,'message'=>'MFA verification required.','code'=>'MFA_REQUIRED','errors'=>[]],202); } auth()->login($user); $user->forceFill(['last_login_at'=>now(),'activated_at'=>$user->activated_at ?: now()])->save(); return $this->ok('Administrator authenticated',['user'=>$user->only(['id','name','email','platform_role','status'])]); }
    public function adminLogout(Request $request): JsonResponse { auth()->logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return $this->ok('Logged out'); }
    public function adminLogoutAll(Request $request): JsonResponse { $user=$request->user(); if($user) DB::table('sessions')->where('user_id',$user->id)->delete(); auth()->logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return $this->ok('Logged out from all sessions'); }
    public function adminMe(Request $request): JsonResponse { if(!auth()->check()) return $this->fail('Unauthenticated.','UNAUTHENTICATED',401); return $this->ok('Administrator',['user'=>auth()->user()]); }
    public function adminMfaSetup(Request $request, AdminMfaService $mfa): JsonResponse { $user=$request->user(); return $this->ok('MFA setup initialized', $mfa->setup($user)); }
    public function adminMfaStatus(Request $request): JsonResponse { $user=$request->user(); return $this->ok('MFA status', ['enabled'=>(bool) $user->mfa_enabled_at, 'enrollment_required'=>in_array($user->platform_role, config('admin.mfa_required_roles'), true) && ! $user->mfa_enabled_at, 'pending_enrollment'=>(bool) $request->session()->get('admin_mfa_setup_user_id')]); }
    public function adminMfaConfirm(Request $request, AdminMfaService $mfa): JsonResponse { $data=$request->validate(['code'=>['required','digits:6']]); $result=$mfa->confirm($request->user(), $data['code']); $request->session()->forget('admin_mfa_setup_user_id'); return $this->ok('MFA enabled. Store your recovery codes securely.', $result); }
    public function adminMfaVerify(Request $request, AdminMfaService $mfa): JsonResponse { $data=$request->validate(['code'=>['required','digits:6']]); $user=User::findOrFail($request->session()->get('admin_mfa_pending_user_id')); abort_unless($mfa->verify($user,$data['code']),422,'Invalid or expired MFA code.'); $request->session()->forget('admin_mfa_pending_user_id'); $request->session()->regenerate(); auth()->login($user); $user->forceFill(['last_login_at'=>now(),'activated_at'=>$user->activated_at ?: now()])->save(); return $this->ok('Administrator authenticated',['user'=>$user->only(['id','name','email','platform_role','status'])]); }
    public function adminMfaRecovery(Request $request, AdminMfaService $mfa): JsonResponse { $data=$request->validate(['code'=>['required','string','max:32']]); $user=User::findOrFail($request->session()->get('admin_mfa_pending_user_id')); abort_unless($mfa->useRecoveryCode($user,$data['code']),422,'Invalid recovery code.'); $request->session()->forget('admin_mfa_pending_user_id'); $request->session()->regenerate(); auth()->login($user); return $this->ok('Administrator authenticated with recovery code',['user'=>$user->only(['id','name','email','platform_role','status'])]); }
}

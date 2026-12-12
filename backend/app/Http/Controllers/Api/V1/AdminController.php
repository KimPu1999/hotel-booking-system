<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AdminAccess as Access;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Support\PasswordPolicy;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private function ok(string $message, mixed $data = []): JsonResponse { return response()->json(['success' => true, 'message' => $message, 'data' => $data, 'meta' => []]); }

    public function permissions(Request $request): JsonResponse
    {
        return $this->ok('Effective permissions loaded', ['permissions' => Access::permissions($request->user())]);
    }

    public function bootstrap(Request $request): JsonResponse
    {
        $user = $request->user();
        $organizations = Access::organizations($user);
        $hotels = Access::hotels($user);
        $workspaces = [['id' => 'platform', 'type' => 'platform', 'name' => 'LUXORA Platform']];
        foreach ($organizations as $organization) $workspaces[] = ['id' => $organization->id, 'type' => 'organization', 'name' => $organization->name];
        foreach ($hotels as $hotel) $workspaces[] = ['id' => $hotel->id, 'type' => 'hotel', 'name' => $hotel->name, 'organization_id' => $hotel->organization_id];
        return $this->ok('Administrator bootstrap loaded', ['user' => $user->only(['id', 'name', 'email', 'platform_role', 'status']), 'roles' => Access::roles($user), 'authentication_stage' => $user->mfa_enabled_at ? 'authenticated' : 'mfa_enrollment_required', 'mfa_enabled' => (bool) $user->mfa_enabled_at, 'permissions' => Access::permissions($user), 'workspaces' => $workspaces, 'organizations' => $organizations, 'hotels' => $hotels]);
    }

    public function dashboard(Request $request): JsonResponse
    {
        $user = $request->user();
        $hotels = Access::hotels($user);
        $hotelIds = $hotels->pluck('id');
        $reservations = DB::table('reservations')->whereIn('hotel_id', $hotelIds);
        $customers = DB::table('users')->where('platform_role', 'customer');
        if (! Access::isPlatformAdmin($user)) $customers->whereIn('id', (clone $reservations)->pluck('customer_id')->filter()->unique());
        return $this->ok('Dashboard context loaded', ['role' => $user->platform_role, 'organizations' => Access::organizations($user)->count(), 'hotels' => $hotels->count(), 'customers' => $customers->count(), 'reservations' => (clone $reservations)->count(), 'pending_approvals' => DB::table('hotels')->whereIn('id', $hotelIds)->where('approval_status', 'pending')->count(), 'system_health' => ['database' => 'healthy', 'redis' => 'unavailable'], 'recent_activity' => DB::table('audit_logs')->where('actor_id', $user->id)->latest()->limit(5)->get(['action', 'resource_type', 'created_at'])]);
    }

    private function scopedAdministratorQuery(Request $request)
    {
        $query = User::query()->where('platform_role', '!=', 'customer')->whereNull('deleted_at');
        if (! Access::isPlatformAdmin($request->user())) {
            $organizationIds = DB::table('organization_memberships')->where('user_id', $request->user()->id)->pluck('organization_id');
            $hotelIds = DB::table('hotel_memberships')->where('user_id', $request->user()->id)->pluck('hotel_id');
            $userIds = DB::table('organization_memberships')->whereIn('organization_id', $organizationIds)->pluck('user_id')->merge(DB::table('hotel_memberships')->whereIn('hotel_id', $hotelIds)->pluck('user_id'))->unique();
            $query->whereIn('id', $userIds);
        }
        return $query;
    }

    public function users(Request $request): JsonResponse
    {
        $query = $this->scopedAdministratorQuery($request)->select(['id', 'name', 'email', 'platform_role', 'status', 'last_login_at', 'created_at']);
        if ($request->filled('search')) $query->where(fn ($q) => $q->where('name', 'ilike', '%'.$request->input('search').'%')->orWhere('email', 'ilike', '%'.$request->input('search').'%'));
        return $this->ok('Administrators loaded', $query->where('platform_role', '!=', 'customer')->latest()->paginate(min(max((int) $request->input('per_page', 25), 1), 100)));
    }

    public function createUser(Request $request): JsonResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', 'max:255', 'unique:users,email'], 'password' => PasswordPolicy::rules(), 'platform_role' => ['required', 'string', 'max:80', 'not_in:customer']]);
        $user = User::create(['name' => trim($data['name']), 'email' => strtolower($data['email']), 'password' => Hash::make($data['password']), 'platform_role' => $data['platform_role'], 'status' => 'active', 'email_verified_at' => now()]);
        DB::table('audit_logs')->insert(['id' => (string) str()->uuid(), 'actor_id' => $request->user()->id, 'action' => 'admin.created', 'resource_type' => 'user', 'resource_id' => $user->id, 'request_id' => $request->header('X-Request-ID'), 'metadata' => json_encode(['platform_role' => $user->platform_role]), 'created_at' => now(), 'updated_at' => now()]);
        return $this->ok('Administrator created', ['user' => $user->only(['id', 'name', 'email', 'platform_role', 'status'])]);
    }

    public function updateUser(Request $request, string $id): JsonResponse
    {
        $user = $this->scopedAdministratorQuery($request)->whereKey($id)->firstOrFail(); $data = $request->validate(['name' => ['sometimes', 'string', 'max:120'], 'platform_role' => ['sometimes', 'string', 'max:80', 'not_in:customer'], 'status' => ['sometimes', 'in:active,suspended,disabled']]);
        abort_unless(Access::isPlatformAdmin($request->user()) || ! array_key_exists('platform_role', $data), 403, 'Only platform administrators may change platform roles.');
        if ($user->id === $request->user()->id && (($data['status'] ?? $user->status) !== 'active' || ($data['platform_role'] ?? $user->platform_role) !== 'super_admin')) abort(422, 'The current platform administrator cannot remove its own active access.');
        if ($user->platform_role === 'super_admin' && (($data['status'] ?? $user->status) !== 'active' || ($data['platform_role'] ?? $user->platform_role) !== 'super_admin') && User::where('platform_role', 'super_admin')->where('status', 'active')->count() <= 1) abort(422, 'The last active Platform Super Admin is protected.');
        $user->update($data); return $this->ok('Administrator updated', ['user' => $user->fresh()->only(['id', 'name', 'email', 'platform_role', 'status'])]);
    }

    public function roles(): JsonResponse { return $this->ok('Roles loaded', DB::table('roles')->orderBy('scope')->orderBy('name')->get()); }
    public function permissionsList(): JsonResponse { return $this->ok('Permissions loaded', DB::table('permissions')->orderBy('scope')->orderBy('name')->get()); }
    public function organizations(Request $request): JsonResponse { return $this->ok('Organizations loaded', Access::organizations($request->user())); }
    public function hotels(Request $request): JsonResponse { return $this->ok('Hotels loaded', Access::hotels($request->user(), $request->input('organization_id'))); }
    public function auditLogs(Request $request): JsonResponse { return $this->ok('Audit logs loaded', DB::table('audit_logs')->latest()->paginate(min(max((int) $request->input('per_page', 25), 1), 100))); }

    public function invitations(Request $request): JsonResponse { return $this->ok('Invitations loaded', DB::table('admin_invitations')->latest()->paginate(min(max((int) $request->input('per_page', 25), 1), 100))); }
    public function createInvitation(Request $request): JsonResponse
    {
        $data=$request->validate(['email'=>['required','email','max:255'],'name'=>['nullable','string','max:120'],'role_id'=>['required','uuid','exists:roles,id'],'organization_id'=>['nullable','uuid','exists:organizations,id'],'hotel_id'=>['nullable','uuid','exists:hotels,id']]);
        $role=DB::table('roles')->where('id',$data['role_id'])->first(); abort_unless($role && $role->scope !== 'platform' && Access::can($request->user(),'users.manage'),403,'Invitation role is not authorized.');
        $token=Str::random(64); DB::table('admin_invitations')->where('email',strtolower($data['email']))->where('status','pending')->update(['status'=>'revoked','revoked_at'=>now(),'updated_at'=>now()]);
        $id=(string)Str::uuid(); DB::table('admin_invitations')->insert(['id'=>$id,'email'=>strtolower($data['email']),'name'=>$data['name']??null,'role_id'=>$data['role_id'],'organization_id'=>$data['organization_id']??null,'hotel_id'=>$data['hotel_id']??null,'invited_by'=>$request->user()->id,'token_hash'=>hash('sha256',$token),'status'=>'pending','expires_at'=>now()->addHours((int)config('admin.invitation_hours')),'created_at'=>now(),'updated_at'=>now()]);
        return $this->ok('Invitation created',['id'=>$id,'status'=>'pending','expires_at'=>now()->addHours((int)config('admin.invitation_hours'))->toIso8601String(),'invitation_token'=>$token]);
    }
    public function revokeInvitation(Request $request,string $id): JsonResponse { $updated=DB::table('admin_invitations')->where('id',$id)->where('status','pending')->update(['status'=>'revoked','revoked_at'=>now(),'updated_at'=>now()]); abort_unless($updated,404,'Invitation not found.'); return $this->ok('Invitation revoked'); }
    public function acceptInvitation(Request $request): JsonResponse
    {
        $data=$request->validate(['token'=>['required','string'],'name'=>['nullable','string','max:120'],'password'=>PasswordPolicy::rules()]); $invitation=DB::table('admin_invitations')->where('token_hash',hash('sha256',$data['token']))->where('status','pending')->first(); abort_unless($invitation && now()->lessThan($invitation->expires_at),422,'Invitation is invalid or expired.');
        $result=DB::transaction(function()use($invitation,$data){$user=User::where('email',$invitation->email)->first(); if($user) abort(422,'An account already exists for this invitation.'); $user=User::create(['name'=>$data['name']??$invitation->name??'LUXORA Administrator','email'=>$invitation->email,'password'=>Hash::make($data['password']),'platform_role'=>'staff','status'=>'active','email_verified_at'=>now(),'activated_at'=>now(),'password_changed_at'=>now()]); if($invitation->organization_id){$membershipId=(string)Str::uuid();DB::table('organization_memberships')->insert(['id'=>$membershipId,'organization_id'=>$invitation->organization_id,'user_id'=>$user->id,'created_at'=>now(),'updated_at'=>now()]);DB::table('membership_role_assignments')->insert(['id'=>(string)Str::uuid(),'role_id'=>$invitation->role_id,'organization_membership_id'=>$membershipId,'created_at'=>now(),'updated_at'=>now()]);} if($invitation->hotel_id){$membershipId=(string)Str::uuid();DB::table('hotel_memberships')->insert(['id'=>$membershipId,'hotel_id'=>$invitation->hotel_id,'user_id'=>$user->id,'created_at'=>now(),'updated_at'=>now()]);DB::table('membership_role_assignments')->insert(['id'=>(string)Str::uuid(),'role_id'=>$invitation->role_id,'hotel_membership_id'=>$membershipId,'created_at'=>now(),'updated_at'=>now()]);} DB::table('admin_invitations')->where('id',$invitation->id)->update(['status'=>'accepted','accepted_at'=>now(),'updated_at'=>now()]); return $user;}); return $this->ok('Invitation accepted',['user'=>$result->only(['id','name','email','status'])]);
    }
}

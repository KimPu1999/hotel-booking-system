<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
class User extends Authenticatable implements MustVerifyEmail { use HasApiTokens, HasFactory, Notifiable, HasUuids, MustVerifyEmailTrait; protected $fillable=['name','email','password','phone','platform_role','status','preferred_locale','preferred_theme','email_verified_at','activated_at','password_changed_at','mfa_enabled_at','mfa_secret','mfa_recovery_code_hashes','mfa_failed_attempts','mfa_locked_until','mfa_last_totp_step','suspension_reason']; protected $hidden=['password','remember_token','mfa_secret','mfa_recovery_code_hashes']; protected function casts(): array { return ['email_verified_at'=>'datetime','last_login_at'=>'datetime','activated_at'=>'datetime','password_changed_at'=>'datetime','mfa_enabled_at'=>'datetime','mfa_recovery_code_hashes'=>'array','mfa_locked_until'=>'datetime','mfa_last_totp_step'=>'integer','password'=>'hashed','mfa_secret'=>'encrypted']; } }


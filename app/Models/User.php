<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class);
    }

    public function downloads()
    {
        return $this->hasMany(\App\Models\Download::class);
    }

    public function referrals() // mes filleuls
    {
        return $this->hasMany(self::class, 'referred_by_user_id');
    }

    public function referrer() // mon parrain
    {
        return $this->belongsTo(self::class, 'referred_by_user_id');
    }

    public function commissionsEarned()
    {
        return $this->hasMany(\App\Models\ReferralCommission::class, 'referrer_user_id');
    }

    public function commissionsGenerated() // commissions liées à moi en tant que filleul
    {
        return $this->hasMany(\App\Models\ReferralCommission::class, 'referred_user_id');
    }

    public function ebooks()
    {
        return $this->belongsToMany(\App\Models\Ebook::class, 'ebook_user')
            ->withTimestamps();
    }

    public function isAdmin(): bool
    {
        return (bool) ($this->is_admin ?? false);
    }

}
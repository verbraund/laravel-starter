<?php

namespace App\Models\Auth;

use App\Enums\Auth\RefreshTokenExpirationType;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RefreshToken extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'token_hash',
        'user_agent',
        'ip_address',
        'expiration_in',
        'expiration_type'
    ];

    protected function casts()
    {
        return [
            'expiration_in' => 'datetime',
            'expiration_type' => RefreshTokenExpirationType::class
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}

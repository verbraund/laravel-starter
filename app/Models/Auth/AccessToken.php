<?php

namespace App\Models\Auth;

use App\Enums\Auth\TokenType;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccessToken extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'type',
        'identifier',
        'signature',
        'user_agent',
        'ip_address',
        'expiration_in',
    ];

    protected function casts(): array
    {
        return [
            'type' => TokenType::class,
            'expiration_in' => 'datetime'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

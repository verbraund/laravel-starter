<?php

namespace App\Models\User;

use App\Enums\LoginFailureReason;
use Illuminate\Database\Eloquent\Model;

class LoginHistory extends Model
{
    protected $table = 'user_login_history';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'is_success',
        'failure_reason',
        'attempted_at'
    ];

    protected function casts()
    {
        return [
            'is_success' => 'boolean',
            'failure_reason' => LoginFailureReason::class,
            'attempted_at' => 'datetime'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

}

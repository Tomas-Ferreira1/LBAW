<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PasswordReset extends Model
{
    protected $table = 'password_reset_tokens';
    public $timestamps = false;

    protected $fillable = [
        'email',
        'token',
        'created_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public static function getEmailByToken(string $token)
    {
        $record = self::where('token', $token)->first();

        if (!$record) {
            return null;
        }

        return $record->email;
    }

    public static function generateToken(string $email)
    {
        $token = Str::random(60);

        self::updateOrInsert(
            ['email' => $email],
            ['token' => $token, 'created_at' => now()]
        );

        return $token;
    }

    public static function validateToken(string $email, string $token)
    {
        $record = self::where('email', $email)->where('token', $token)->first();

        if (!$record) {
            return false;
        }
    }

    public static function deleteToken(string $email)
    {
        self::where('email', $email)->delete();
    }
}

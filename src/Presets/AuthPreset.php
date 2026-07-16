<?php

declare(strict_types=1);

namespace Hekal\PayloadMask\Presets;

final class AuthPreset
{
    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return [
            'password',
            'password_confirmation',
            'passwd',
            'secret',
            'token',
            'access_token',
            'refresh_token',
            'api_key',
            'apikey',
            'authorization',
            'auth',
            'client_secret',
            'private_key',
            'jwt',
            'session_id',
        ];
    }

    /**
     * @return list<string>
     */
    public static function patterns(): array
    {
        return [
            '/\bBearer\s+[A-Za-z0-9\-._~+\/]+=*/i',
            '/\beyJ[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\b/',
        ];
    }
}

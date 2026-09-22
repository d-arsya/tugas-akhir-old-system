<?php

namespace App\Services;

use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class NewAdminSsoService
{
    /**
     * Proxy a login to the new admin API and relay its Set-Cookie response.
     *
     * @return array|null Decoded `data` payload (accessToken, refreshToken, user), or null on failure.
     */
    public function login(string $email, string $password): ?array
    {
        return $this->call('/admin/auth/login', [
            'email' => $email,
            'password' => $password,
        ]);
    }

    /**
     * Proxy a refresh-token exchange to the new admin API and relay its Set-Cookie response.
     *
     * @return array|null Decoded `data` payload (accessToken, refreshToken, user), or null on failure.
     */
    public function refresh(string $refreshToken): ?array
    {
        return $this->call('/admin/auth/refresh', [
            'refreshToken' => $refreshToken,
        ]);
    }

    private function call(string $path, array $payload): ?array
    {
        $apiUrl = config('services.new_admin.api_url');

        if (empty($apiUrl)) {
            return null;
        }

        try {
            $jar = new CookieJar();

            $response = Http::asJson()
                ->timeout(3)
                ->withOptions(['cookies' => $jar])
                ->post(rtrim($apiUrl, '/') . $path, $payload);

            if ($response->failed()) {
                Log::warning("SSO {$path} failed", [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'token_tail' => isset($payload['refreshToken']) ? substr($payload['refreshToken'], -12) : null,
                ]);

                return null;
            }

            $this->relayCookies($jar);

            return $response->json('data');
        } catch (Throwable $e) {
            Log::warning("SSO {$path} errored", ['message' => $e->getMessage()]);

            return null;
        }
    }

    private function relayCookies(CookieJar $jar): void
    {
        foreach ($jar->toArray() as $cookie) {
            $minutes = isset($cookie['Expires'])
                ? max(1, (int) ceil(($cookie['Expires'] - time()) / 60))
                : 0;

            Cookie::queue(Cookie::make(
                $cookie['Name'],
                $cookie['Value'],
                $minutes,
                $cookie['Path'] ?? '/',
                $cookie['Domain'] ?? null,
                $cookie['Secure'] ?? false,
                $cookie['HttpOnly'] ?? true,
                false,
                $cookie['SameSite'] ?? 'Lax'
            ));
        }
    }
}

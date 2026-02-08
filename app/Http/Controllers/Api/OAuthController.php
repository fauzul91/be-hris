<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OAuthService;
use Laravel\Socialite\Facades\Socialite;

class OAuthController extends Controller
{
    protected $oauthService;

    public function __construct(OAuthService $oauthService)
    {
        $this->oauthService = $oauthService;
    }
    public function redirectToProvider($provider)
    {
        if (!in_array($provider, ['google', 'github'])) {
            return response()->json(['error' => 'Provider tidak didukung'], 422);
        }

        return response()->json([
            'url' => Socialite::driver($provider)->stateless()->redirect()->getTargetUrl()
        ]);
    }
    public function callback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();
            [$user, $token] = $this->oauthService->handleSocialUser($socialUser, $provider);
            $cookie = cookie('auth_token', $token, 60, '/', null, true, true);

            $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');
            return redirect($frontendUrl . '/auth/success')->withCookie($cookie);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Auth failed'], 401);
        }
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Features;
use App\Models\SecuritySetting;
use Jenssegers\Agent\Agent;

class SecurityController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get or create security settings
        $securitySettings = SecuritySetting::firstOrCreate(
            ['user_id' => $user->id],
            [
                'login_alerts' => true,
                'suspicious_activity_alerts' => true,
                'password_change_confirmation' => true,
            ]
        );

        // Get active sessions (mock data for now - real implementation would query sessions table)
        $sessions = $this->getActiveSessions();

        return view('profile.notifications', compact('user', 'securitySettings', 'sessions'));
    }

    public function enable2FA(Request $request)
    {
        $user = Auth::user();

        if (!$user->two_factor_secret) {
            $user->forceFill([
                'two_factor_secret' => encrypt(app(\PragmaRX\Google2FA\Google2FA::class)->generateSecretKey()),
            ])->save();
        }

        return response()->json([
            'qr_code' => $user->twoFactorQrCodeSvg(),
            'secret' => decrypt($user->two_factor_secret),
        ]);
    }

    public function confirm2FA(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = Auth::user();

        $google2fa = app(\PragmaRX\Google2FA\Google2FA::class);
        $valid = $google2fa->verifyKey(decrypt($user->two_factor_secret), $request->code);

        if ($valid) {
            $user->forceFill([
                'two_factor_confirmed_at' => now(),
                'two_factor_recovery_codes' => encrypt(json_encode($this->generateRecoveryCodes())),
            ])->save();

            return response()->json(['success' => true, 'recovery_codes' => json_decode(decrypt($user->two_factor_recovery_codes))]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid code'], 422);
    }

    public function disable2FA(Request $request)
    {
        $user = Auth::user();

        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        return response()->json(['success' => true]);
    }

    public function updateSecurityPreferences(Request $request)
    {
        $request->validate([
            'login_alerts' => 'boolean',
            'suspicious_activity_alerts' => 'boolean',
            'password_change_confirmation' => 'boolean',
        ]);

        $settings = SecuritySetting::updateOrCreate(
            ['user_id' => Auth::id()],
            $request->only(['login_alerts', 'suspicious_activity_alerts', 'password_change_confirmation'])
        );

        return response()->json(['success' => true]);
    }

    public function revokeAllSessions(Request $request)
    {
        Auth::logoutOtherDevices($request->password);

        return response()->json(['success' => true]);
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        $user = Auth::user();
        Auth::logout();
        $user->delete();

        return redirect('/')->with('status', 'Account deleted successfully');
    }

    private function getActiveSessions()
    {
        $agent = new Agent();

        // Mock data - in production, query sessions table
        return collect([
            [
                'id' => session()->getId(),
                'device' => $agent->platform() . ' • ' . $agent->browser(),
                'location' => 'New York, United States',
                'ip_address' => request()->ip(),
                'last_active' => 'now',
                'is_current' => true,
            ],
        ]);
    }

    private function generateRecoveryCodes()
    {
        return collect(range(1, 8))->map(function () {
            return bin2hex(random_bytes(4));
        })->toArray();
    }
}

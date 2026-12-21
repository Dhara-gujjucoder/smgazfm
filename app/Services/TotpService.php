<?php

namespace App\Services;

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TotpService
{
    public function __construct(private Google2FA $google2fa)
    {
    }

    /**
     * Return the user's persistent TOTP secret, creating one if missing.
     */
    public function ensureSecret(User $user): string
    {
        if (! empty($user->google2fa_secret)) {
            return $user->google2fa_secret;
        }

        $secret = $this->generateUniqueSecret();

        $user->forceFill([
            'google2fa_secret' => $secret,
        ])->save();

        return $secret;
    }

    public function verify(string $secret, string $code): bool
    {
        try {
            return (bool) $this->google2fa->verifyKey($secret, $code);
        } catch (\Throwable) {
            return false;
        }
    }

    public function qrCodeSvg(User $user, string $secret): string
    {
        $otpauthUrl = $this->google2fa->getQRCodeUrl(
            $this->issuer(),
            $user->email,
            $secret
        );

        return (string) QrCode::format('svg')->size(180)->margin(1)->generate($otpauthUrl);
    }

    public function currentOtp(string $secret): string
    {
        return $this->google2fa->getCurrentOtp($secret);
    }

    private function generateUniqueSecret(): string
    {
        do {
            $secret = $this->google2fa->generateSecretKey(16);
        } while (User::where('google2fa_secret', $secret)->exists());

        return $secret;
    }

    private function issuer(): string
    {
        return config('app.name') ?: 'Asarco SmartLearn';
    }
}

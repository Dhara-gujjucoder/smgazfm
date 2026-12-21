<?php

namespace App\Services;

use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class MicrosoftMailService
{
    protected $client;
    protected $clientId;
    protected $clientSecret;

    public function __construct()
    {
        $this->client = new Client();

        $this->clientId = Config::get('custom.MS_CLIENT_ID');
        $this->clientSecret = Config::get('custom.MS_CLIENT_SECRET');
    }

    /**
     * Returns the access token from the database. If the token has expired, it will
     * be refreshed using the refresh token.
     *
     * @throws \Exception
     * @return string
     */
    public function getAccessToken()
    {
        $token = DB::table('ms_tokens')->first();

        if (!$token) {
            throw new \Exception("Microsoft token not found");
        }

        if (Carbon::now()->lt(Carbon::parse($token->expires_at))) {
            return $token->access_token;
        }
        // dd($token);
        return $this->refreshToken($token->refresh_token);
    }

    public function refreshToken($refreshToken)
    {
        // dd($this->clientId, $this->clientSecret, $refreshToken);
        $response = $this->client->post(
            'https://login.microsoftonline.com/consumers/oauth2/v2.0/token',
            [
                'form_params' => [
                    'client_id' => $this->clientId,
                    'client_secret' => $this->clientSecret,
                    'grant_type' => 'refresh_token',
                    'refresh_token' => $refreshToken,
                    'scope' => 'offline_access Mail.Send User.Read'
                ]
            ]
        );

        $data = json_decode($response->getBody(), true);

        DB::table('ms_tokens')->update([
            'access_token' => $data['access_token'],
            'refresh_token' => $data['refresh_token'],
            'expires_at' => now()->addSeconds($data['expires_in'])
        ]);

        return $data['access_token'];
    }

    public function sendMail($to, $subject, $content)
    {
        $token = $this->getAccessToken();

        $response = $this->client->post(
            'https://graph.microsoft.com/v1.0/me/sendMail',
            [
                'headers' => [
                    'Authorization' => 'Bearer '.$token,
                    'Content-Type' => 'application/json'
                ],
                'json' => [
                    'message' => [
                        'subject' => $subject,
                        'body' => [
                            'contentType' => 'Text',
                            'content' => $content
                        ],
                        'toRecipients' => [
                            [
                                'emailAddress' => [
                                    'address' => $to
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        );

        return $response->getStatusCode();
    }
}
<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MicrosoftAuthController extends Controller
{
    public function connect()
    {
        $query = http_build_query([
            'client_id' => config('custom.MS_CLIENT_ID'),
            'response_type' => 'code',
            'redirect_uri' => config('custom.MS_REDIRECT_URI'),
            'response_mode' => 'query',
            'scope' => 'offline_access Mail.Send User.Read'
        ]);

        return redirect(
            'https://login.microsoftonline.com/consumers/oauth2/v2.0/authorize?' . $query
        );
    }

    public function callback(Request $request)
    {
        $client = new Client();

        $response = $client->post(
            'https://login.microsoftonline.com/consumers/oauth2/v2.0/token',
            [
                'form_params' => [
                    'client_id' => config('custom.MS_CLIENT_ID'),
                    'client_secret' => config('custom.MS_CLIENT_SECRET'),
                    'grant_type' => 'authorization_code',
                    'code' => $request->code,
                    'redirect_uri' => config('custom.MS_REDIRECT_URI'),
                    'scope' => 'offline_access Mail.Send User.Read'
                ]
            ]
        );

        $data = json_decode($response->getBody(), true);

        DB::table('ms_tokens')->updateOrInsert(
            ['id' => 1],
            [
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'],
                'expires_at' => now()->addSeconds($data['expires_in'])
            ]
        );

        return "Microsoft account connected successfully";
    }
}

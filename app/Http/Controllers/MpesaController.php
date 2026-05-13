<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Carbon\Carbon;
use App\Http\Controllers\Controller;

class MpesaController extends Controller
{
    public function getAccessToken()
    {
        $client = new Client();
        $response = $client->request('GET', 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials', [
            'headers' => [
                'Authorization' => 'Basic ' . env('MPESA_AUTHORIZATION_KEY'),
                'Content-Type'  => 'application/json',
            ],
        ]);

        return json_decode($response->getBody(), true)['access_token'] ?? null;
    }

    /**
     * Initiate M-Pesa STK Push
     */
    public function stkPush($phone, $amount)
    {
        // Get Access Token
        $accessToken = $this->getAccessToken();
        if (!is_string($accessToken)) {
            return $accessToken; // Return error if access token retrieval failed
        }

        // Generate Timestamp and Password
        $timestamp = Carbon::now()->format('YmdHis');
        $shortcode = env('MPESA_SHORTCODE');
        $passkey = env('MPESA_PASSKEY');

        if (!$shortcode || !$passkey) {
            return ['error' => 'MPESA_SHORTCODE or MPESA_PASSKEY is missing in .env'];
        }

        $password = base64_encode($shortcode . $passkey . $timestamp);

        // Debugging: Check Password
        \Log::info('Generated Password:', ['password' => $password]);

        try {
            $client = new Client();
            $response = $client->post('https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    "BusinessShortCode" => env('MPESA_SHORTCODE'),
                    "Password" => $password,
                    "Timestamp" => $timestamp,
                    "TransactionType" => "CustomerPayBillOnline",
                    "Amount" => $amount,
                    "PartyA" => $phone,
                    "PartyB" => env('MPESA_SHORTCODE'),
                    "PhoneNumber" => $phone,
                    "CallBackURL" => env('MPESA_CALLBACK_URL'),
                    "AccountReference" => "PQ Payment",
                    "TransactionDesc" => "Supplier Qualification Payment"
                ]
            ]);

            $responseData = json_decode($response->getBody(), true);
            \Log::info('STK Push Response:', $responseData);
            return $responseData;

        } catch (\GuzzleHttp\Exception\RequestException $e) {
            \Log::error('STK Push Request Failed:', [
                'error' => $e->getMessage(),
                'response' => $e->getResponse() ? json_decode($e->getResponse()->getBody(), true) : null
            ]);
            return [
                'error' => 'STK Push request failed',
                'message' => $e->getMessage(),
                'response' => $e->getResponse() ? json_decode($e->getResponse()->getBody(), true) : null,
            ];
        }

    }

    public function mpesaCallback(Request $request)
    {
        \Log::info('M-Pesa Callback:', $request->all());
        return response()->json(['message' => 'Callback received']);
    }

}

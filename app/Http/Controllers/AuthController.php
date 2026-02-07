<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use RestHelper;

class AuthController extends Controller
{
    public function getToken(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);


        $header = [];
        $header['Accept'] = 'application/json';
        $header['Content-Type'] = 'application/json';

        $data = array();
        $data['email'] = $request->input('email');

        $endpoint = env('ALPHALINE_API_URL') . 'generate-token';

        $response = RestHelper::post($endpoint, $header, $data);
        if($response->status() == 200) 
        {
            // store session
            Session::put('alphaline_token', $response->json()['token']);

            return redirect()->route('dashboard');
        }
    }
}
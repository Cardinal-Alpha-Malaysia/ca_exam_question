<?php

use Illuminate\Support\Facades\Http;

class RestHelper {

    public static function post($url, $header = [], $data = [])
    {
        $response = Http::withHeaders($header)
            ->withoutVerifying()
            ->asJson()
            ->post($url, $data);

        return $response;
    }

    public static function get($url, $header = [])
    {
        $response = Http::withHeaders($header)
            ->withoutVerifying()
            ->get($url);

        return $response;
    }

    public static function put($url, $header = [], $data = [])
    {
        $response = Http::withHeaders($header)
            ->withoutVerifying()
            ->asJson()
            ->put($url, $data);

        return $response;
    }
}
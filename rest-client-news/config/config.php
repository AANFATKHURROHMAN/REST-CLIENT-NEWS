
<?php

// API KEY NEWSAPI
define('NEWS_API_KEY', '5019af39f4254a0b9fe51a2c0b9f5c5a');

// FUNCTION REQUEST API MENGGUNAKAN CURL
function http_request_get($url)
{
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,

        // HEADER REQUEST
        CURLOPT_HTTPHEADER => [
            'X-Api-Key: ' . NEWS_API_KEY,
            'Accept: application/json',
            'User-Agent: RestClientNews/1.0'
        ],

        // IDENTITAS APLIKASI
        CURLOPT_USERAGENT => 'RestClientNews/1.0'
    ]);

    // EKSEKUSI REQUEST
    $response = curl_exec($curl);

    // CEK ERROR CURL
    $curlError = curl_error($curl);

    // AMBIL HTTP STATUS
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    return [
        'body' => $response,
        'http_code' => $httpCode,
        'curl_error' => $curlError
    ];
}

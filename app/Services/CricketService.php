<?php

namespace App\Services;

use GuzzleHttp\Client;

class CricketService
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = env('CRICKET_API_KEY');
    }

    public function getLiveScores()
    {
        $url = 'https://api.cricapi.com/v1/currentMatches';  // URL from your chosen API
        $response = $this->client->get($url, [
            'query' => [
                'apikey' => $this->apiKey
            ]
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }
}

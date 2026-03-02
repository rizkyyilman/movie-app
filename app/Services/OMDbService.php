<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

class OMDbService
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => config('services.omdb.base_url'),
        ]);

        $this->apiKey = config('services.omdb.key');
    }

    public function search($query, $page = 1)
{
    $response = $this->client->get('', [
        'query' => [
            'apikey' => $this->apiKey,
            's' => $query,
            'page' => $page
        ]
    ]);

    return json_decode($response->getBody(), true);
}

    public function detail($imdbId)
    {
        $response = $this->client->get('', [
            'query' => [
                'apikey' => $this->apiKey,
                'i' => $imdbId,
            ]
        ]);

        return json_decode($response->getBody(), true);
    }

    public function randomMovies()
{
    $keywords = ['batman', 'avengers', 'spiderman', 'harry', 'star', 'love', 'war', 'king'];

    $randomKeyword = $keywords[array_rand($keywords)];

    return $this->search($randomKeyword);
}
}
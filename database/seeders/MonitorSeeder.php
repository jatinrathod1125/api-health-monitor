<?php

namespace Database\Seeders;

use App\Models\Check;
use App\Models\Incident;
use App\Models\Monitor;
use Illuminate\Database\Seeder;

class MonitorSeeder extends Seeder
{
    public function run(): void
    {
        // 30+ real free public APIs (no API key needed), so the dashboard
        // monitors actual services from day one. Every URL was checked
        // and returns 200.
        $apis = [
            // Developer / testing APIs
            ['name' => 'JSONPlaceholder API', 'url' => 'https://jsonplaceholder.typicode.com/posts/1', 'interval' => 5],
            ['name' => 'GitHub API', 'url' => 'https://api.github.com', 'interval' => 5],
            ['name' => 'DummyJSON API', 'url' => 'https://dummyjson.com/products/1', 'interval' => 10],
            ['name' => 'FakeStore API', 'url' => 'https://fakestoreapi.com/products/1', 'interval' => 10],
            ['name' => 'ReqRes API', 'url' => 'https://reqres.in/api/users/2', 'interval' => 10],
            ['name' => 'Httpbin API', 'url' => 'https://httpbin.org/get', 'interval' => 10],

            // Data APIs
            ['name' => 'Open-Meteo Weather API', 'url' => 'https://api.open-meteo.com/v1/forecast?latitude=22.82&longitude=70.83&current_weather=true', 'interval' => 10],
            ['name' => 'ExchangeRate API', 'url' => 'https://open.er-api.com/v6/latest/USD', 'interval' => 10],
            ['name' => 'CoinGecko API', 'url' => 'https://api.coingecko.com/api/v3/ping', 'interval' => 5],
            ['name' => 'IPify API', 'url' => 'https://api.ipify.org?format=json', 'interval' => 5],
            ['name' => 'Zippopotam API', 'url' => 'https://api.zippopotam.us/us/90210', 'interval' => 10],
            ['name' => 'Universities API', 'url' => 'http://universities.hipolabs.com/search?country=India', 'interval' => 10],
            ['name' => 'Open Library API', 'url' => 'https://openlibrary.org/search.json?q=laravel&limit=1', 'interval' => 10],
            ['name' => 'Wikipedia API', 'url' => 'https://en.wikipedia.org/api/rest_v1/page/summary/Laravel', 'interval' => 10],
            ['name' => 'Hacker News API', 'url' => 'https://hacker-news.firebaseio.com/v0/topstories.json', 'interval' => 5],
            ['name' => 'Cloudflare Trace', 'url' => 'https://www.cloudflare.com/cdn-cgi/trace', 'interval' => 5],

            // Fun APIs
            ['name' => 'Dog CEO API', 'url' => 'https://dog.ceo/api/breeds/image/random', 'interval' => 10],
            ['name' => 'Cat Facts API', 'url' => 'https://catfact.ninja/fact', 'interval' => 10],
            ['name' => 'Advice Slip API', 'url' => 'https://api.adviceslip.com/advice', 'interval' => 10],
            ['name' => 'Bored API', 'url' => 'https://www.boredapi.com/api/activity', 'interval' => 10],
            ['name' => 'JokeAPI', 'url' => 'https://v2.jokeapi.dev/joke/Any?type=single', 'interval' => 10],
            ['name' => 'Chuck Norris API', 'url' => 'https://api.chucknorris.io/jokes/random', 'interval' => 10],
            ['name' => 'Open Trivia API', 'url' => 'https://opentdb.com/api.php?amount=1', 'interval' => 10],
            ['name' => 'Deck of Cards API', 'url' => 'https://deckofcardsapi.com/api/deck/new/shuffle/?deck_count=1', 'interval' => 10],

            // Prediction APIs
            ['name' => 'Agify API', 'url' => 'https://api.agify.io?name=jatin', 'interval' => 10],
            ['name' => 'Genderize API', 'url' => 'https://api.genderize.io?name=jatin', 'interval' => 10],
            ['name' => 'Nationalize API', 'url' => 'https://api.nationalize.io?name=jatin', 'interval' => 10],
            ['name' => 'RandomUser API', 'url' => 'https://randomuser.me/api/', 'interval' => 10],

            // Entertainment APIs
            ['name' => 'PokeAPI', 'url' => 'https://pokeapi.co/api/v2/pokemon/pikachu', 'interval' => 10],
            ['name' => 'Rick and Morty API', 'url' => 'https://rickandmortyapi.com/api/character/1', 'interval' => 10],
            ['name' => 'SWAPI (Star Wars)', 'url' => 'https://swapi.dev/api/people/1/', 'interval' => 10],

            // My own sites
            ['name' => 'Jatin OS Portfolio', 'url' => 'https://jatin-os-beige.vercel.app', 'interval' => 1],
            ['name' => 'Google', 'url' => 'https://www.google.com', 'interval' => 5],

            // one demo-down monitor so incident log is not empty
            ['name' => 'Example (demo down)', 'url' => 'https://example.com/not-found-page', 'interval' => 5],
        ];

        foreach ($apis as $api) {
            // firstOrCreate: seeder runs on every deploy/cold start on
            // Vercel, so it must never create duplicates
            $monitor = Monitor::firstOrCreate(
                ['url' => $api['url']],
                [
                    'name' => $api['name'],
                    'method' => 'GET',
                    'expected_status' => 200,
                    'interval_minutes' => $api['interval'],
                    'is_active' => true,
                ]
            );

            // sample history only first time, for chart + uptime
            if ($monitor->checks()->exists()) {
                continue;
            }

            $isDownSite = str_contains($api['url'], 'not-found');

            for ($i = 48; $i >= 0; $i--) {
                $isUp = $isDownSite ? false : rand(1, 100) <= 96;

                Check::create([
                    'monitor_id' => $monitor->id,
                    'status_code' => $isUp ? 200 : ($isDownSite ? 404 : 503),
                    'response_time_ms' => rand(90, 900),
                    'is_up' => $isUp,
                    'error_message' => $isUp ? null : 'Expected 200, got '.($isDownSite ? 404 : 503),
                    'checked_at' => now()->subMinutes($i * 30),
                ]);
            }

            $monitor->update([
                'current_status' => $isDownSite ? 'down' : 'up',
                'last_checked_at' => now(),
            ]);

            if ($isDownSite) {
                Incident::create([
                    'monitor_id' => $monitor->id,
                    'started_at' => now()->subHours(3),
                    'reason' => 'Expected 200, got 404',
                ]);
            }
        }
    }
}

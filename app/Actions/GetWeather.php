<?php

namespace App\Actions;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Lorisleiva\Actions\Concerns\AsAction;

class GetWeather
{
    use AsAction;

    public function handle(Request $request)
    {
        $city = $request->city ?? 'Jakarta';

        $apiKey = env('WEATHER_API_KEY');
        $response = Http::get("https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units=metric");

        return $response->json();
    }
}

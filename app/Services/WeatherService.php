<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService
{
    public function getWeatherBasedSuggestions($city = 'London')
    {
        $response = Http::get("https://api.openweathermap.org/data/2.5/weather", [
            'q' => $city,
            'appid' => config('services.openweather.key'),
            'units' => 'metric'
        ]);
        
        if ($response->successful()) {
            $temp = $response->json()['main']['temp'];
            
            if ($temp < 15) {
                // Cold weather - suggest warm dishes
                $suggestions = MenuItem::whereHas('category', function($q) {
                    $q->whereIn('name', ['Soup', 'Hot Drinks', 'Main Course']);
                })->where('is_available', true)->inRandomOrder()->take(3)->get();
            } elseif ($temp > 25) {
                // Hot weather - suggest cold dishes
                $suggestions = MenuItem::whereHas('category', function($q) {
                    $q->whereIn('name', ['Cold Drinks', 'Salads', 'Desserts']);
                })->where('is_available', true)->inRandomOrder()->take(3)->get();
            } else {
                // Normal weather - suggest random
                $suggestions = MenuItem::where('is_available', true)->inRandomOrder()->take(5)->get();
            }
            
            return $suggestions;
        }
        
        return collect([]);
    }
}

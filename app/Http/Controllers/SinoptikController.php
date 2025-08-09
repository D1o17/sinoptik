<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SinoptikController extends Controller
{
        public function show(Request $request)
    {

        $city = $request->input('city');

        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => $city,
            'appid' => env('OPENWEATHER_API_KEY'),
            'units' => 'metric',
            'lang' => 'ru',
        ]);

        $data = $response->json();
        $temp = $data['main']['temp'] ?? null;
        $weather = $data['weather'][0]['description'] ?? null;

      //  $weatherUrl = "https://openweathermap.org/find?q=" . urlencode($city);
        $weatherUrl = "https://sinoptik.ua/pohoda/" . urlencode($city);
        $weatherUrl = mb_strtolower($weatherUrl);

        return view('weather', compact('city', 'temp', 'weather', 'weatherUrl'));
    }




       // public function translate($transl)
   // {

        //$apiKey = env('GOOGLE_TRANSLATE_API_KEY');

        //$response = Http::withHeaders([
            //'Content-Type' => 'application/json',
        //])->post("https://translation.googleapis.com/language/translate/v2?key={$apiKey}", [
           // 'q' => $transl,
           // 'source' => 'uk',
           // 'target' => 'en',
           // 'format' => 'text',
       // ]);

      //  $context  = stream_context_create($options);
      //  $response = file_get_contents($url, false, $context);
       // $responseData = json_decode($response, true);

   // }

}

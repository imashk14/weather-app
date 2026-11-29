<?php

namespace App\Controller;

use App\Entity\Forecast;
use App\Service\WeatherUtil;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherApiController extends AbstractController
{
    public function __construct(
        private readonly WeatherUtil $weatherUtil
    ) {
    }

    #[Route('/api/v1/weather', name: 'app_weather_api')]
    public function index(
        #[MapQueryParameter] string $country,
        #[MapQueryParameter] string $place,
        #[MapQueryParameter] string $format = 'json',
        #[MapQueryParameter('twig')] bool $twig = false
    ): JsonResponse|int|Response
    {
        $forecasts = $this->weatherUtil->getForecastForCountryAndCity($country, $place);

        if ($twig) {
            switch ($format) {
                case 'csv':
                    return $this->render('weather_api/index.csv.twig', [
                        'country' => $country,
                        'place' => $place,
                        'forecasts' => $forecasts,
                    ]);
                case 'json':
                    return $this->render('weather_api/index.json.twig', [
                        'country' => $country,
                        'place' => $place,
                        'forecasts' => $forecasts,
                    ]);
            }
        }

        if ($format === 'csv') {
            $csv = "place,country,date,celsius,overcast,rain,wind\n";

            foreach ($forecasts as $f) {
                $csv .= implode(',', [
                        $place,
                        $country,
                        $f->getDate()->format('Y-m-d'),
                        $f->getTemperature(),
                        $f->getFahrenheit(),
                        $f->getOvercast(),
                        $f->getRain(),
                        $f->getWind(),
                    ]) . "\n";
            }

            return new Response($csv, 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="weather.csv"',
            ]);
        }

        if ($format == 'json') {
            return $this->json([
                'place' => $place,
                'country' => $country,
                'forecast' => array_map(fn(Forecast $f) => [
                    'date' => $f->getDate()->format('Y-m-d'),
                    'celsius' => $f->getTemperature(),
                    'fahrenheit' => $f->getFahrenheit(),
                    'overcast' => $f->getOvercast(),
                    'rain' => $f->getRain(),
                    'wind' => $f->getWind(),
                ], $forecasts)
            ]);
        }

        return 1;
    }
}

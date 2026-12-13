<?php

namespace App\Controller;

use App\Repository\PlaceRepository;
use App\Service\WeatherUtil;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherController extends AbstractController
{
    #[Route('/weather/{country}/{city}', name: 'app_weather')]
    public function City(
        string $country,
        string $city,
        PlaceRepository $placeRepository,
        WeatherUtil $util,
    ): Response
    {
        $city = str_replace('-', ' ', $city);

        $place = $placeRepository->findOneByCountryAndCity($country, $city);

        if (!$place) {
            throw $this->createNotFoundException('Nie znaleziono takiego miasta.');
        }

        $measurements = $util->getWeatherForLocation($place);

        return $this->render('weather/city.html.twig', [
            'place' => $place,
            'measurements' => $measurements,
        ]);
    }
}

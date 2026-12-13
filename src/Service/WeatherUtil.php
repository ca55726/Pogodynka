<?php
declare(strict_types=1);

namespace App\Service;

use App\Entity\Measurement;
use App\Entity\Place;
use App\Repository\MeasurementRepository;
use App\Repository\PlaceRepository;

class WeatherUtil
{
    public function __construct(
        private PlaceRepository $placeRepository,
        private MeasurementRepository $measurementRepository,
    ) {
    }

    /**
     * @return Measurement[]
     */
    public function getWeatherForLocation(Place $location): array
    {
        return $this->measurementRepository->findBy([
            'place' => $location,
        ]);
    }

    /**
     * @return Measurement[]
     */
    public function getWeatherForCountryAndCity(string $countryCode, string $city): array
    {
        $place = $this->placeRepository->findOneByCountryAndCity($countryCode, $city);

        if (!$place) {
            return [];
        }

        return $this->getWeatherForLocation($place);
    }
}

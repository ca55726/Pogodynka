<?php

namespace App\Command;

use App\Repository\PlaceRepository;
use App\Service\WeatherUtil;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'weather:place',
    description: 'Add a short description for your command',
)]
class WeatherPlaceCommand{
    public function __construct(
        private PlaceRepository $placeRepository,
        private WeatherUtil $weatherUtil,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Location ID')] int $id,
    ): int {
        $place = $this->placeRepository->find($id);

        if (!$place) {
            $io->error(sprintf('Place with ID %d not found.', $id));
            return Command::FAILURE;
        }

        $measurements = $this->weatherUtil->getWeatherForLocation($place);

        $io->writeln(sprintf('Place: %s', $place->getCity()));
        $io->table(['Date', 'Temperature'], array_map(fn($m) => [
            $m->getDate()->format('Y-m-d'),
            $m->getTemperature(),
        ], $measurements));

        return Command::SUCCESS;
    }
}

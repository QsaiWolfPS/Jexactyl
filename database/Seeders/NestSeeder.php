<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Jexactyl\Services\Nests\NestCreationService;
use Jexactyl\Contracts\Repository\NestRepositoryInterface;

class NestSeeder extends Seeder
{
    /**
     * @var \Jexactyl\Services\Nests\NestCreationService
     */
    private $creationService;

    /**
     * @var \Jexactyl\Contracts\Repository\NestRepositoryInterface
     */
    private $repository;

    /**
     * NestSeeder constructor.
     */
    public function __construct(
        NestCreationService $creationService,
        NestRepositoryInterface $repository
    ) {
        $this->creationService = $creationService;
        $this->repository = $repository;
    }

    /**
     * Run the seeder to add missing nests to the Panel.
     *
     * @throws \Jexactyl\Exceptions\Model\DataValidationException
     */
    public function run()
    {
        $items = $this->repository->findWhere([
            'author' => 'support@jexactyl.com',
        ])->keyBy('name')->toArray();

        $this->createMinecraftNest(array_get($items, 'Minecraft'));
        $this->createSourceEngineNest(array_get($items, 'Source Engine'));
        $this->createGTANest(array_get($items, 'GTA'));
        $this->createCSNest(array_get($items, 'CS'));
        $this->createDiscordNest(array_get($items, 'Discord'));
        $this->createWebsiteNest(array_get($items, 'Website'));
    }

    /**
     * Create the Minecraft nest to be used later on.
     *
     * @throws \Jexactyl\Exceptions\Model\DataValidationException
     */
    private function createMinecraftNest(array $nest = null)
    {
        if (is_null($nest)) {
            $this->creationService->handle([
                'private' => false,
                'name' => 'Minecraft',
                'description' => 'Minecraft - the classic game from Mojang. With support for Vanilla MC, Spigot, and many others',
            ], 'support@jexactyl.com');
        }
    }

    /**
     * Create the Source Engine Games nest to be used later on.
     *
     * @throws \Jexactyl\Exceptions\Model\DataValidationException
     */
    private function createSourceEngineNest(array $nest = null)
    {
        if (is_null($nest)) {
            $this->creationService->handle([
                'private' => false,
                'name' => 'Source Engine',
                'description' => 'Includes support for most Source Dedicated Server games',
            ], 'support@jexactyl.com');
        }
    }

    /**
     * Create the GTA nest to be used later on.
     *
     * @throws \Jexactyl\Exceptions\Model\DataValidationException
     */
    private function createGTANest(?array $nest = null)
    {
        if (is_null($nest)) {
            $this->creationService->handle([
                'name' => 'GTA',
                'description' => 'Grand Theft Auto multiplayer modifications.',
            ], 'support@pterodactyl.io');
        }
    }

    /**
     * Create the CS nest to be used later on.
     *
     * @throws \Jexactyl\Exceptions\Model\DataValidationException
     */
    private function createCSNest(?array $nest = null)
    {
        if (is_null($nest)) {
            $this->creationService->handle([
                'name' => 'CS',
                'description' => 'Counter-Strike servers.',
            ], 'support@pterodactyl.io');
        }
    }

    /**
     * Create the Discord nest to be used later on.
     *
     * @throws \Jexactyl\Exceptions\Model\DataValidationException
     */
    private function createDiscordNest(?array $nest = null)
    {
        if (is_null($nest)) {
            $this->creationService->handle([
                'name' => 'Discord',
                'description' => 'Discord bots and related software.',
            ], 'support@pterodactyl.io');
        }
    }

    /**
     * Create the Website nest to be used later on.
     *
     * @throws \Jexactyl\Exceptions\Model\DataValidationException
     */
    private function createWebsiteNest(?array $nest = null)
    {
        if (is_null($nest)) {
            $this->creationService->handle([
                'name' => 'Website',
                'description' => 'Web servers and frameworks.',
            ], 'support@pterodactyl.io');
        }
    }
}

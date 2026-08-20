<?php

namespace Jexactyl\Http\Controllers\Api\Client\Servers;

use Jexactyl\Models\Server;
use Illuminate\Http\Response;
use Jexactyl\Repositories\Eloquent\ServerRepository;
use Jexactyl\Services\Servers\ReinstallServerService;
use Jexactyl\Http\Controllers\Api\Client\ClientApiController;
use Jexactyl\Http\Requests\Api\Client\Servers\Settings\RenameServerRequest;
use Jexactyl\Http\Requests\Api\Client\Servers\Settings\SetDockerImageRequest;
use Jexactyl\Http\Requests\Api\Client\Servers\Settings\ReinstallServerRequest;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SettingsController extends ClientApiController
{
    /**
     * SettingsController constructor.
     */
    public function __construct(
        private ServerRepository $repository,
        private ReinstallServerService $reinstallServerService
    ) {
        parent::__construct();
    }

    /**
     * Renames a server.
     *
     * @throws \Jexactyl\Exceptions\Model\DataValidationException
     * @throws \Jexactyl\Exceptions\Repository\RecordNotFoundException
     */
    public function rename(RenameServerRequest $request, Server $server): JsonResponse
    {
        $name = $request->input('name');
        $description = $request->input('description') ?? $server->description;
        $this->repository->update($server->id, [
            'name' => $name,
            'description' => $description,
        ]);

        if ($server->name !== $name) {
            Activity::event('server:settings.rename')
                ->property(['old' => $server->name, 'new' => $name])
                ->log();
        }

        if ($server->description !== $description) {
            Activity::event('server:settings.description')
                ->property(['old' => $server->description, 'new' => $description])
                ->log();
        }

        return new JsonResponse([], Response::HTTP_NO_CONTENT);
    }

    /**
     * Reinstalls the server on the daemon.
     *
     * @throws \Throwable
     */
    public function reinstall(ReinstallServerRequest $request, Server $server): JsonResponse
    {
        $this->reinstallServerService->handle($server);

        Activity::event('server:reinstall')->log();

        return new JsonResponse([], Response::HTTP_ACCEPTED);
    }

    /**
     * Changes the Docker image in use by the server.
     *
     * @throws \Throwable
     */
    public function dockerImage(SetDockerImageRequest $request, Server $server): JsonResponse
    {
        if (!in_array($server->image, array_values($server->egg->docker_images))) {
            throw new BadRequestHttpException('This server\'s Docker image has been manually set by an administrator and cannot be updated.');
        }

        $original = $server->image;
        $server->forceFill(['image' => $request->input('docker_image')])->saveOrFail();

        if ($original !== $server->image) {
            Activity::event('server:startup.image')
                ->property(['old' => $original, 'new' => $request->input('docker_image')])
                ->log();
        }

        return new JsonResponse([], Response::HTTP_NO_CONTENT);
    }

    /**
     * Renews the server by adding the configured amount of days to its renewal date.
     *
     * @throws \Throwable
     */
    public function renew(Request $request, Server $server): Response
    {
        $user = $request->user();
        if (!$user->root_admin && optional($user->adminRole)->name !== 'Administrator') {
            throw new AccessDeniedHttpException('Only administrators can renew servers.');
        }

        if (is_null($server->renewal_date)) {
            throw new BadRequestHttpException('This server is not subject to renewal.');
        }

        $renewalDate = Carbon::parse($server->renewal_date);
        $threshold = config('billing.renewal.threshold', 7);
        $daysToAdd = config('billing.renewal.days', 30);
        
        $daysRemaining = Carbon::now()->diffInDays($renewalDate, false);

        if ($daysRemaining > $threshold) {
            throw new BadRequestHttpException("You can only renew your server when there is {$threshold} days or less remaining.");
        }

        $server->update([
            'renewal_date' => $renewalDate->addDays($daysToAdd),
        ]);

        Activity::event('server:renewal')->log();

        return $this->returnNoContent();
    }
}

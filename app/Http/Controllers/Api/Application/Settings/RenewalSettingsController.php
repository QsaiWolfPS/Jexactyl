<?php

namespace Everest\Http\Controllers\Api\Application\Settings;

use Illuminate\Http\Request;
use Everest\Contracts\Repository\SettingsRepositoryInterface;
use Everest\Http\Controllers\Api\Application\ApplicationApiController;

class RenewalSettingsController extends ApplicationApiController
{
    /**
     * RenewalSettingsController constructor.
     */
    public function __construct(
        private SettingsRepositoryInterface $settings
    ) {
        parent::__construct();
    }

    /**
     * Update a specific renewal setting.
     */
    public function update(Request $request)
    {
        $key = $request->input('key');
        $value = $request->input('value');

        if (in_array($key, ['renewal:days', 'renewal:threshold'])) {
            $this->settings->set('billing:' . $key, $value);
        }

        return response('', 204);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\Settings\SettingUpdateRequest;
use App\Services\YandexService;
use Illuminate\Support\Facades\Redirect;

class SettingController extends Controller
{
    public function update(SettingUpdateRequest $request, YandexService $yandexService)
    {
        $user = auth()->user();
        $oldLink = $user->setting?->yandex_link;
        $user->setting()->updateOrCreate(
            ['user_id' => $user->id],
            $request->validated()
        );

        if ($request->yandex_link !== $oldLink && $request->yandex_link) {
            $reviewsData = $yandexService->importReviews($user);

            foreach ($reviewsData as $reviewData) {
                $user->reviews()->updateOrCreate(
                    ['external_id' => $reviewData['external_id']],
                    $reviewData
                );
            }

            return Redirect::back()->with('status', 'import-started');
        }

        return Redirect::back()->with('status', 'settings-updated');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserConsentRequest;
use App\Models\ConsentVersion;
use App\Models\UserConsent;
use Illuminate\Http\Request;

class UserConsentController extends Controller
{
    public function record(CreateUserConsentRequest $request)
    {
        if (!$request->has('accept') || $request->input('accept') === false) {
            return response()->json(['status' => 'declined'])->cookie(
                'user_consent',
                json_encode([
                    'declined_at' => now()->toDateTimeString()
                ]),
                1440, // 1 day
                '/',
                null,
                false,
                false
            );
        }

        $guid = $request->input('guid') ?? \Illuminate\Support\Str::uuid();
        $version = $request->input('version');

        UserConsent::create([
            'guid' => $guid,
            'accepted_at' => now(),
            'version' => $version
        ]);

        return response()->json(['status' => 'ok'])->cookie(
            'user_consent', 
            json_encode([
                'guid' => $guid,
                'accepted_at' => now()->toDateTimeString(),
                'version' => $version
            ]), 
            525600, // 1 year
            '/', 
            null, 
            false, 
            false
        );
    }

    public function check(Request $request)
    {
        $consent = $request->cookie('user_consent');

        if (!$consent) {
            return response()->json(['valid' => false]);
        }

        $data = json_decode($consent, true);

        if (isset($data['declined_at']) && $data['declined_at']) {
            return response()->json(['valid' => true]);
        }

        if (!isset($data['guid'], $data['accepted_at'], $data['version'])) {
            return response()->json(['valid' => false]);
        }

        $exists = UserConsent::where('guid', $data['guid']);

        if (!$exists->exists()) {
            return response()->json(['valid' => false]);
        }

        $latest_consent = ConsentVersion::select(['version'])
            ->orderByDesc('version')
            ->first();
        if ($exists->first()->version < $latest_consent->version) {
            return response()->json(['valid' => false]);
        }

        return response()->json(['valid' => $exists->exists()]);
    }
}

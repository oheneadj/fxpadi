<?php

namespace App\Http\Controllers;

use App\Models\Integration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IntegrationController extends Controller
{
    /**
     * Show the integrations page
     */
    public function index()
    {
        $user = Auth::user();

        // Define available services
        $availableServices = ['google_drive', 'github'];

        // Get or create integrations for each service
        foreach ($availableServices as $service) {
            $user->integrations()->firstOrCreate([
                'service' => $service,
            ], [
                'enabled' => false,
            ]);
        }

        $integrations = $user->integrations;

        return view('profile.integrations', compact('integrations'));
    }

    /**
     * Toggle an integration on/off
     */
    public function toggle(Request $request, $service)
    {
        $user = Auth::user();

        $integration = $user->integrations()->where('service', $service)->first();

        if ($integration) {
            $integration->update([
                'enabled' => !$integration->enabled,
            ]);
        }

        return redirect()->route('profile.integrations')->with('success', 'Integration updated successfully!');
    }
}

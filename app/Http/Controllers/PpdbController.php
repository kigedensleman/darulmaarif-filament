<?php

namespace App\Http\Controllers;

use App\Services\SmartPortalClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PpdbController extends Controller
{
    public function create(SmartPortalClient $smart): RedirectResponse
    {
        $unit = app('currentUnit');

        return redirect()->away($smart->portalUrl($unit->smart_unit_code));
    }

    public function store(Request $request, SmartPortalClient $smart): RedirectResponse
    {
        $unit = app('currentUnit');

        return redirect()->away($smart->portalUrl($unit->smart_unit_code));
    }
}

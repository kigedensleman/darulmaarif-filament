<?php

namespace App\Http\Controllers;

use App\Services\SmartPortalClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PpdbController extends Controller
{
    public function create(SmartPortalClient $smart): View
    {
        $unit = app('currentUnit');
        return view('portal.ppdb', [
            'currentUnit' => $unit,
            'defaultUnitCode' => $unit->smart_unit_code ?: 'paud-tk',
            'smartPortalUrl' => $smart->portalUrl($unit->smart_unit_code),
        ]);
    }

    public function store(Request $request, SmartPortalClient $smart): RedirectResponse
    {
        $unit = app('currentUnit');
        $validated = $request->validate([
            'unit' => ['required', 'in:paud-tk,tpq-mdtu,mts'],
            'full_name' => ['required', 'string', 'max:150'],
            'gender' => ['required', 'in:L,P'],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['required', 'string', 'max:500'],
            'parent_name' => ['required', 'string', 'max:150'],
            'parent_phone' => ['required', 'string', 'max:40'],
            'previous_school' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $result = $smart->submitPpdb([
            ...$validated,
            'source_domain' => $unit->domain,
        ]);

        if (! $result['ok']) {
            return back()
                ->withInput()
                ->withErrors(['ppdb' => $result['message']]);
        }

        $regNumber = data_get($result, 'data.reg_number', '-');

        return back()->with('status', "Pendaftaran berhasil diteruskan ke SMART. Nomor registrasi: {$regNumber}");
    }
}

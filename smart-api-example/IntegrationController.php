<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IntegrationController extends Controller
{
    public function summary(): JsonResponse
    {
        return response()->json([
            'students_total' => DB::table('students')->count(),
            'applicants_total' => DB::table('applicants')->count(),
        ]);
    }

    public function storePpdb(Request $request): JsonResponse
    {
        $data = $request->validate([
            'unit' => ['required', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:150'],
            'gender' => ['nullable', 'in:L,P'],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:500'],
            'parent_name' => ['nullable', 'string', 'max:150'],
            'parent_phone' => ['nullable', 'string', 'max:40'],
            'previous_school' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'source_domain' => ['nullable', 'string', 'max:150'],
        ]);

        $regNumber = 'SMART-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

        DB::table('applicants')->insert([
            'reg_number' => $regNumber,
            'unit' => $data['unit'],
            'full_name' => $data['full_name'],
            'gender' => $data['gender'] ?? null,
            'birth_place' => $data['birth_place'] ?? null,
            'birth_date' => $data['birth_date'] ?? null,
            'address' => $data['address'] ?? null,
            'parent_name' => $data['parent_name'] ?? null,
            'parent_phone' => $data['parent_phone'] ?? null,
            'previous_school' => $data['previous_school'] ?? null,
            'notes' => trim(($data['notes'] ?? '') . ' [Sumber: ' . ($data['source_domain'] ?? 'cms') . ']'),
            'status' => 'baru',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'reg_number' => $regNumber,
            'status' => 'baru',
        ], 201);
    }
}

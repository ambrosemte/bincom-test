<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ElectionController extends Controller
{
    public function showPollingUnitResult(Request $request)
    {
        $lgas = DB::table('lga')
            ->where('state_id', 25)
            ->get();

        $pollingUnits = DB::table('polling_unit')
            ->whereIn('lga_id', $lgas->pluck('lga_id'))
            ->orderBy('polling_unit_name')
            ->get();

        $selectedPollingUnit = $request->input('polling-unit-id');

        $results = [];

        if ($selectedPollingUnit) {
            $results = DB::table('announced_pu_results')
                ->where('polling_unit_uniqueid', $selectedPollingUnit)
                ->get();
        }

        return view('polling-unit-result', compact('pollingUnits', 'results', 'selectedPollingUnit'));
    }

    public function showLgaResult(Request $request)
    {
        $lgas = DB::table('lga')
            ->where('state_id', 25)
            ->orderBy('lga_name')
            ->get();

        $selectedLga = $request->lga_id;
        $summedResults = collect();

        if ($selectedLga) {
            $summedResults = DB::table('announced_pu_results')
                ->join('polling_unit', 'polling_unit.uniqueid', '=', 'announced_pu_results.polling_unit_uniqueid')
                ->select(
                    'announced_pu_results.party_abbreviation',
                    DB::raw('SUM(announced_pu_results.party_score) as total_score')
                )
                ->where('polling_unit.lga_id', $selectedLga)
                ->groupBy('announced_pu_results.party_abbreviation')
                ->orderByDesc('total_score')
                ->get();
        }

        return view('lga-result', compact('lgas', 'summedResults', 'selectedLga'));
    }

    public function createPollingUnit()
    {
        $lgas = DB::table('lga')
            ->where('state_id', 25)
            ->orderBy('lga_name')
            ->get();

        $wards = DB::table('ward')
            ->whereIn('lga_id', $lgas->pluck('lga_id'))
            ->orderBy('ward_name')
            ->get();

        $parties = [
            'PDP',
            'DPP',
            'ACN',
            'PPA',
            'CDC',
            'JP',
            'ANPP',
            'LABO',
            'CPP'
        ];

        return view('new-polling-unit', compact('lgas', 'wards', 'parties'));
    }

    public function storePollingUnit(Request $request)
    {
        $request->validate([
            'polling_unit_name' => 'required|string|max:255',
            'polling_unit_number' => 'required|string|max:50',
            'lga_id' => 'required|integer',
            'ward_id' => 'required|integer',
            'entered_by_user' => 'required|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            $nextId = DB::table('polling_unit')->max('polling_unit_id') + 1;

            $newPollingUnitId = DB::table('polling_unit')->insertGetId([
                'polling_unit_id' => $nextId,
                'polling_unit_name' => $request->polling_unit_name,
                'polling_unit_number' => $request->polling_unit_number,
                'ward_id' => $request->ward_id,
                'lga_id' => $request->lga_id,
                'uniquewardid' => 0,
                'lat' => null,
                'long' => null,
                'entered_by_user' => $request->entered_by_user,
                'date_entered' => now(),
                'user_ip_address' => $request->ip(),
            ]);

            foreach ($request->party_score as $party => $score) {
                DB::table('announced_pu_results')->insert([
                    'polling_unit_uniqueid' => $newPollingUnitId,
                    'party_abbreviation' => $party,
                    'party_score' => $score ?? 0,
                    'entered_by_user' => $request->entered_by_user,
                    'date_entered' => now(),
                    'user_ip_address' => $request->ip(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('polling-unit.create')
                ->with('success', 'Polling unit and results saved successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Something went wrong while saving the result.');
        }
    }
}

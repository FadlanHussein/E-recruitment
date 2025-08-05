<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    public function index()
    {
        $summary = [
            'fptk' => DB::table('fptk')->where('status', 'open')->count(),
            'posting' => DB::table('posting')->where('status', 'open')->count(),
            'operator' => DB::table('applicants')->where('position', 'operator')->count(),
            'staff' => DB::table('applicants')->where('position', 'staff')->count(),
        ];

        return view('dashboard', compact('summary'));
    }

    public function chartData()
    {
        // Label 12 bulan
        $allLabels = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        // Ambil data dari database untuk seluruh bulan
        $dataA = array_fill(0, 12, 0);
        $dataB = array_fill(0, 12, 0);

        // Data type A
        $resultA = DB::table('applications')
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->where('type', 'A')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        foreach ($resultA as $month => $total) {
            $dataA[$month - 1] = $total;
        }

        // Data type B
        $resultB = DB::table('applications')
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->where('type', 'B')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        foreach ($resultB as $month => $total) {
            $dataB[$month - 1] = $total;
        }

        // Ambil 6 bulan terakhir dari bulan sekarang
        $now = now();
        $currentMonth = (int)$now->format('n'); // 1-12
        $indexes = [];
        for ($i = 5; $i >= 0; $i--) {
            $idx = ($currentMonth - 1 - $i + 12) % 12;
            $indexes[] = $idx;
        }

        // Ambil label dan data hanya 6 bulan terakhir
        $barLabels = [];
        $displayDataA = [];
        $displayDataB = [];
        foreach ($indexes as $i) {
            $barLabels[] = $allLabels[$i];
            $displayDataA[] = $dataA[$i];
            $displayDataB[] = $dataB[$i];
        }

        // Pie chart
        $pieData = DB::table('applicants')
            ->select('division', DB::raw('count(*) as total'))
            ->groupBy('division')
            ->get();

        return response()->json([
            'barChart' => [
                'labels' => $barLabels,
                'dataA' => $displayDataA,
                'dataB' => $displayDataB
            ],
            'pieChart' => [
                'labels' => $pieData->pluck('division'),
                'data' => $pieData->pluck('total')
            ]
        ]);
    }

    public function storeApplicant(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'position' => 'required|in:operator,staff',
            'division' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::table('applicants')->insert([
            'name' => $request->input('name'),
            'position' => $request->input('position'),
            'division' => $request->input('division'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Data berhasil disimpan');
    }

    public function form()
    {
        return view('form-applicant');
    }
}

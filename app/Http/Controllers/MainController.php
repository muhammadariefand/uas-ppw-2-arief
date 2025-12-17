<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pekerjaan;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index()
    {
        $genderData = Pegawai::select('gender', DB::raw('count(*) as total'))
            ->groupBy('gender')
            ->pluck('total', 'gender');

        $pekerjaanData = Pekerjaan::withCount('pegawai')
            ->orderByDesc('pegawai_count')
            ->limit(5)
            ->get();

        return view('index', [
            'genderLabels'    => $genderData->keys()->values(),
            'genderTotals'    => $genderData->values(),
            'pekerjaanLabels' => $pekerjaanData->pluck('nama'),
            'pekerjaanTotals' => $pekerjaanData->pluck('pegawai_count'),
        ]);
    }

}

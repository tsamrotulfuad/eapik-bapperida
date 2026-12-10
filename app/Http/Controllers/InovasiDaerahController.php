<?php

namespace App\Http\Controllers;

use App\Models\InovasiDaerah;
use Illuminate\Http\Request;

class InovasiDaerahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = InovasiDaerah::where('is_published', true);

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('judul_inovasi', 'like', "%{$keyword}%")
                  ->orWhere('nama_perangkat_daerah', 'like', "%{$keyword}%")
                  ->orWhere('nama_inovator', 'like', "%{$keyword}%")
                  ->orWhere('rancang_bangun', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('tahapan')) {
            $query->where('tahapan_inovasi', $request->tahapan);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_inovasi', $request->jenis);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_inovasi', $request->tahun);
        }

        $inovasis = $query->orderByDesc('tahun_inovasi')
                          ->latest()
                          ->paginate(9);

        $tahuns = InovasiDaerah::where('is_published', true)
                               ->select('tahun_inovasi')
                               ->distinct()
                               ->orderByDesc('tahun_inovasi')
                               ->pluck('tahun_inovasi');

        return view('inovasi', compact('inovasis', 'tahuns'));
    }
}
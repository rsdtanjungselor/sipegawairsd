<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $allowedStatuses = ['PNS', 'PPPK', 'TK BLUD', 'TK APBD'];

        // Hanya hitung total dari status tertentu
        $totalPegawai = User::whereIn('status_pegawai', $allowedStatuses)->count();

        // Statistik status pegawai (hanya 4 jenis)
        $statByStatus = User::whereIn('status_pegawai', $allowedStatuses)
            ->get()
            ->groupBy('status_pegawai')
            ->map->count();

        // Statistik pendidikan terakhir (hanya dari pegawai dengan status yang diizinkan)
        $statByPendidikan = User::whereIn('status_pegawai', $allowedStatuses)
            ->whereNotNull('pendidikan_terakhir')
            ->where('pendidikan_terakhir', '!=', '')
            ->get()
            ->groupBy('pendidikan_terakhir')
            ->map->count();

        // Statistik ruangan
        $statByRuangan = User::whereIn('status_pegawai', $allowedStatuses)
            ->whereNotNull('ruangan')
            ->where('ruangan', '!=', '')
            ->get()
            ->groupBy('ruangan')
            ->map->count();

        // Statistik pangkat
        $statByPangkat = User::whereIn('status_pegawai', $allowedStatuses)
            ->whereNotNull('pangkat')
            ->where('pangkat', '!=', '')
            ->get()
            ->groupBy('pangkat')
            ->map->count();

        return view('dashboard', compact(
            'totalPegawai',
            'statByStatus',
            'statByPendidikan',
            'statByRuangan',
            'statByPangkat'
        ));
    }
}

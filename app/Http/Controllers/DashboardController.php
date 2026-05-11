<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Menentukan tanggal hari ini
        $harini = date("Y-m-d");
        $bulanini = (int) date("m");
        $tahunini = date("Y");

        // Mengambil NIK karyawan yang sedang login
        $nik = Auth::guard('karyawan')->user()->nik;

        // Mengambil data presensi hari ini
        $presensihariini = DB::table('presensi')
            ->where('nik', $nik)
            ->where('tgl_presensi', $harini)
            ->first();

        // Mengambil histori presensi bulan ini
        $historibulanini = DB::table('presensi')
            ->where('nik', $nik)
            ->whereRaw('YEAR(tgl_presensi)=' . $tahunini)
            ->whereRaw('MONTH(tgl_presensi)=' . $bulanini)
            ->orderBy('tgl_presensi')
            ->get();

        // Rekap presensi untuk menghitung jumlah hadir dan jumlah terlambat
        $rekappresensi = DB::table('presensi')
            ->selectRaw('COUNT(nik) as jmlhadir, SUM(IF(jam_in > "07:00", 1, 0)) as jmlterlambat')
            ->where('nik', $nik)
            ->whereRaw('MONTH(tgl_presensi)=' . $bulanini)
            ->whereRaw('YEAR(tgl_presensi)=' . $tahunini)
            ->first();

        // Leaderboard presensi (Menampilkan semua karyawan yang hadir hari ini)
        $leaderboard = DB::table('presensi')
            ->join('karyawan', 'presensi.nik', '=', 'karyawan.nik')
            ->where('tgl_presensi', $harini)
            ->orderBy('jam_in', 'asc')
            ->select('karyawan.nama_lengkap', 'karyawan.jabatan', 'presensi.jam_in')
            ->get();

        // Daftar nama bulan untuk tampilkan bulan sesuai indeks
        $namabulan = [
            '',
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $rekapizin = DB::table('pengajuan_izin')
            ->selectRaw('SUM(IF(status="i",1,0)) as jmlizin, SUM(IF(status="s",1,0)) as jmlsakit')
            ->where('nik', $nik)
            ->whereRaw('MONTH(tgl_izin) = ?', [$bulanini])
            ->whereRaw('YEAR(tgl_izin) = ?', [$tahunini])
            ->where('status_approved', 1)
            ->first();

        // Pastikan data dikirim ke view
        return view('dashboard.dashboard', compact(
            'presensihariini',
            'historibulanini',
            'namabulan',
            'bulanini',
            'tahunini',
            'rekappresensi',
            'leaderboard',
            'rekapizin'
        ));
    }

    public function dashboardadmin()
    {
        $hariini = date("Y-m-d");
        $bulanini = (int) date("m");
        $tahunini = date("Y");

        $rekappresensi = DB::table('presensi')
            ->selectRaw('COUNT(nik) as jmlhadir, SUM(IF(jam_in > "07:00",1,0)) as jmlterlambat')
            ->where('tgl_presensi', $hariini)
            ->first();

        $rekapizin = DB::table('pengajuan_izin')
            ->selectRaw('SUM(IF(status="i",1,0)) as jmlizin,SUM(IF(status="s",1,0)) as jmlsakit')
            ->where('tgl_izin', $hariini)
            ->where('status_approved', 1)
            ->first();

        return view('dashboard.dashboardadmin', compact('rekappresensi', 'rekapizin'));
    }
}
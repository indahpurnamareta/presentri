<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Http\Request;

class StatistikController extends Controller
{
public function guru(Request $request, $idUser)
{
    $queryPresensi = Presensi::where('id_user', $idUser);
    $queryPengajuan = Pengajuan::where('id_user', $idUser)->where('status', 'disetujui');

    // 2. Filter Tanggal 
    if ($request->has('semester') && $request->semester != 'semua' && $request->semester != '') {
        $parts = explode('-', $request->semester);
        
        if (count($parts) == 2) {
            $tahun = $parts[0];       
            $tipeSemester = strtolower($parts[1]);  

            if ($tipeSemester == 'ganjil') {
                $tanggalMulai = $tahun . '-07-01';
                $tanggalSelesai = $tahun . '-12-31';
            } else {
                $tanggalMulai = $tahun . '-01-01';
                $tanggalSelesai = $tahun . '-06-30';
            }

            // Terapkan filter rentang tanggal 
            $queryPresensi->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);
            $queryPengajuan->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai]);
        }
    }

    $tepat_waktu = (clone $queryPresensi)
        ->where('status', 'hadir')
        ->where(function($q) {
            $q->where('status_keterlambatan', '!=', 'terlambat')
              ->orWhereNull('status_keterlambatan')
              ->orWhere('status_keterlambatan', '');
        })
        ->count();

    // Terlambat: jika status_keterlambatan = 'terlambat'
    $terlambat = (clone $queryPresensi)
        ->where('status_keterlambatan', 'terlambat')
        ->count();


    $alpha = (clone $queryPresensi)
        ->where(function($q) {
            $q->where('status', 'alpha')
              ->orWhere('status', 'alfa');
        })
        ->count();

    $dinas_luar = (clone $queryPresensi)
        ->where('status', 'dinas_luar')
        ->count();

    $wfh = (clone $queryPresensi)
        ->where('status', 'wfh')
        ->count();

    $izin = (clone $queryPengajuan)
        ->where(function($q) {
            $q->where('jenis_pengajuan', 'Izin')
              ->orWhere('jenis_pengajuan', 'izin');
        })
        ->count();

    $sakit = (clone $queryPengajuan)
        ->where(function($q) {
            $q->where('jenis_pengajuan', 'Sakit')
              ->orWhere('jenis_pengajuan', 'sakit');
        })
        ->count();

    $cuti = (clone $queryPengajuan)
        ->where(function($q) {
            $q->where('jenis_pengajuan', 'Cuti')
              ->orWhere('jenis_pengajuan', 'cuti');
        })
        ->count();

    return response()->json([
        'tepat_waktu' => $tepat_waktu,
        'terlambat'   => $terlambat,
        'izin'        => $izin,
        'sakit'       => $sakit,
        'cuti'        => $cuti,
        'dinas_luar'  => $dinas_luar,
        'wfh'         => $wfh,
        'alpha'       => $alpha,
    ]);
}

    public function kepsek()
    {
        $totalGuru = User::where('role', 'guru')->count();
        $hadir = Presensi::whereDate('tanggal', now())->count();
        
        $izin = Pengajuan::whereDate('tanggal_mulai', now())
            ->where('jenis_pengajuan', 'Izin')
            ->count();

        $sakit = Pengajuan::whereDate('tanggal_mulai', now())
            ->where('jenis_pengajuan', 'Sakit')
            ->count();

        return response()->json([
            'total_guru' => $totalGuru,
            'hadir' => $hadir,
            'izin' => $izin,
            'sakit' => $sakit,
        ]);
    }
}
<?php

namespace App\Http\Controllers\Admin;

use SimpleSoftwareIO\QrCode\Facades\QrCode as QR;
use App\Http\Controllers\Controller;
use App\Models\QrCode;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QrCodeController extends Controller
{
    public function index(Request $request)
    {
       
        $qr = QrCode::firstOrCreate(
            [], 
            [
                'nama_qr' => 'QR Code Presensi Utama',
                'kode_qr' => 'QR-' . strtoupper(Str::random(8)),
                'status'  => 'aktif'
            ]
        );

        return view(
            'admin.pages.qr_code.index',
            compact('qr')
        );
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_qr' => 'required'
        ]);

        $qr = QrCode::findOrFail($id);

        
        $qr->update([
            'nama_qr' => $request->nama_qr,
            'kode_qr' => 'QR-' . strtoupper(Str::random(8)),
            'status'  => 'aktif' 
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Kode QR berhasil diperbarui (Regenerated)!'
            );
    }

    public function print($id)
    {
        $qr = QrCode::findOrFail($id);

        return view(
            'admin.pages.qr_code.print',
            compact('qr')
        );
    }
}
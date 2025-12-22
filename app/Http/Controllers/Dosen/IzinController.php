<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Izin;
use App\Models\Matkul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IzinController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $matkuls = Matkul::where('dosen_id', $user->id)->get();
        
        $selectedMatkulId = $request->get('matkul_id');
        
        $query = Izin::whereIn('matkul_id', $matkuls->pluck('id'))
            ->with(['mahasiswa.user', 'matkul'])
            ->orderBy('created_at', 'desc');
        
        if ($selectedMatkulId) {
            $query->where('matkul_id', $selectedMatkulId);
        }
        
        $izins = $query->get();
        
        return view('dosen.izin', compact('matkuls', 'izins', 'selectedMatkulId'));
    }

    public function approve($id)
    {
        $user = auth()->user();
        $izin = Izin::with('matkul')->findOrFail($id);
        
        if ($izin->matkul->dosen_id != $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk validasi izin ini');
        }
        
        $izin->status = 'approved';
        $izin->validated_by = $user->id;
        $izin->validated_at = now();
        $izin->save();

        // set presence for that mahasiswa on that date to 'izin' and lock it
        $presence = \App\Models\Presence::firstOrNew([
            'matkul_id' => $izin->matkul_id,
            'mahasiswa_id' => $izin->mahasiswa_id,
            'tanggal' => $izin->tanggal,
        ]);
        $presence->status = 'izin';
        $presence->recorded_by = $user->id;
        $presence->locked = true;
        $presence->save();

        return redirect()->back()->with('success', 'Izin berhasil disetujui dan presensi diperbarui');
    }

    public function reject($id)
    {
        $user = auth()->user();
        $izin = Izin::with('matkul')->findOrFail($id);
        
        if ($izin->matkul->dosen_id != $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk validasi izin ini');
        }
        
        $izin->status = 'rejected';
        $izin->validated_by = $user->id;
        $izin->validated_at = now();
        $izin->save();

        // set presence to alpha and lock
        $presence = \App\Models\Presence::firstOrNew([
            'matkul_id' => $izin->matkul_id,
            'mahasiswa_id' => $izin->mahasiswa_id,
            'tanggal' => $izin->tanggal,
        ]);
        $presence->status = 'alpha';
        $presence->recorded_by = $user->id;
        $presence->locked = true;
        $presence->save();

        return redirect()->back()->with('success', 'Izin berhasil ditolak dan presensi diperbarui');
    }

    public function showBukti($id)
    {
        $user = auth()->user();
        $izin = Izin::with('matkul')->findOrFail($id);
        
        // Pastikan dosen punya akses ke izin ini
        if ($izin->matkul->dosen_id != $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat bukti ini');
        }
        
        if (!$izin->bukti_file) {
            abort(404, 'File bukti tidak ditemukan');
        }
        
        // Cek apakah file ada
        if (!Storage::disk('public')->exists($izin->bukti_file)) {
            abort(404, 'File bukti tidak ditemukan di storage');
        }
        
        $path = Storage::disk('public')->path($izin->bukti_file);
        $mimeType = Storage::disk('public')->mimeType($izin->bukti_file);
        
        return response()->file($path, [
            'Content-Type' => $mimeType,
        ]);
    }
}

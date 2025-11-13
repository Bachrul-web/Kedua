<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataEntry;

class DataEntryController extends Controller
{
    public function store(Request $request)
    {
        $role = auth()->user()->role;

        $rules = match($role){
            'kaling' => [
                'jumlah_penduduk' => 'required|integer|min:0',
                'jumlah_kk'       => 'required|integer|min:0',
                'laki_laki'       => 'required|integer|min:0',
                'perempuan'       => 'required|integer|min:0',
                'meninggal'       => 'required|integer|min:0',
                'disabilitas'     => 'required|integer|min:0',
            ],
            'pkk' => [
                'ibu_hamil'          => 'required|integer|min:0',
                'lansia'             => 'required|integer|min:0',
                'balita'             => 'required|integer|min:0',
                'remaja'             => 'required|integer|min:0',
                'pengelolaan_sampah' => 'required|integer|min:0',
                'umkm'               => 'required|integer|min:0',
            ],
            default => []
        };

        $validated = $request->validate($rules);

        DataEntry::create([
            'user_id' => auth()->id(),
            'data'    => $validated,
        ]);

        return back()->with('success', 'Data berhasil disimpan.');
    }
}
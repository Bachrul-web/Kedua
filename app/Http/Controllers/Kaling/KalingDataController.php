<?php
namespace App\Http\Controllers\Kaling;

use App\Http\Controllers\Controller;
use App\Models\KalingData;
use Illuminate\Http\Request;

class KalingDataController extends Controller{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;

    public function index(){
        $rows = auth()->user()->kalingData()->latest('periode')->get();
        return view('kaling.index', compact('rows'));
    }
    public function create(){
        return view('kaling.create');
    }
    public function store(Request $r){
        $r->validate([
            'periode'=>'required|size:7|unique:kaling_data,periode,user_id',
            'penduduk'=>'required|integer|min:0',
            'kk'=>'required|integer|min:0',
            'laki'=>'required|integer|min:0',
            'perempuan'=>'required|integer|min:0',
            'meninggal'=>'required|integer|min:0',
            'disabilitas'=>'required|integer|min:0',
        ]);
        auth()->user()->kalingData()->create($r->all());
        return redirect()->route('kaling.data.index')->with('success','Tersimpan');
    }
    public function edit(KalingData $record){
        $this->authorize('update',$record);
        return view('kaling.edit', compact('record'));
    }
    public function update(Request $r, KalingData $record){
        $this->authorize('update',$record);
        $r->validate([ /* same */ ]);
        $record->update($r->all());
        return redirect()->route('kaling.data.index')->with('success','Diupdate');
    }
    public function destroy(KalingData $record){
        $this->authorize('delete',$record);
        $record->delete();
        return redirect()->route('kaling.data.index')->with('success','Dihapus');
    }
}

?>
<?php

namespace App\Http\Controllers\PKK;
use App\Http\Controllers\Controller;
use App\Models\PKKdata;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class PkkDataController extends Controller{
    use AuthorizesRequests;
    public function index(){
        $rows = auth()->user()->pkkData()->latest('periode')->get();
        return view('pkk.index', compact('rows'));
    }
    public function create(){
        return view('pkk.create');
    }
    public function store(Request $r){
        $r->validate([
            'periode'=>'required|size:7|unique:pkk_data,periode,user_id',
            'ibu_hamil'=>'required|integer|min:0',
            'lansia'=>'required|integer|min:0',
            'balita'=>'required|integer|min:0',
            'remaja'=>'required|integer|min:0',
            'pengelolaan_sampah'=>'required|integer|min:0',
            'umkm'=>'required|integer|min:0',
        ]);
        auth()->user()->pkkData()->create($r->all());
        return redirect()->route('pkk.data.index')->with('success','Tersimpan');
    }
    public function edit(PKKdata $record){
        $this->authorize('update',$record);
        if (view()->exists('pkk.edit')) {
            return view('pkk.edit', compact('record'));
        }
        $html = '<!doctype html><html><head><meta charset="utf-8"><title>Edit PKK</title></head><body><h1>Edit PKK Record</h1><pre>' . e(json_encode($record->toArray(), JSON_PRETTY_PRINT)) . '</pre></body></html>';
        return response($html);
    }
    public function update(Request $r, PKKdata $record){
        $this->authorize('update',$record);
        $r->validate([ /* same */ ]);
        $record->update($r->all());
        return redirect()->route('pkk.data.index')->with('success','Diupdate');
    }
    public function destroy(PKKdata $record){
        $this->authorize('delete',$record);
        $record->delete();
        return redirect()->route('pkk.data.index')->with('success','Dihapus');
    }
}
?>
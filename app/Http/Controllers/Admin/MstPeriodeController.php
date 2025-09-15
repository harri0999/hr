<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MstPeriode;


class MstPeriodeController extends Controller
{
    public function MasterPeriodeView() {
        $periode = MstPeriode::orderBy('periode', 'DESC')->latest()->get();
        return view('admin.master.periode_master_view', compact('periode'));
    }

    public function MasterPeriodeAdd() {
        return view('admin.master.periode_master_add');
    }

    public function MasterPeriodeStore(Request $request) {
        MstPeriode::create([            
            'periode' => strtoupper($request->periode),
            'awal' => $request->awal,
            'akhir' => $request->akhir,
        ]);
       
        $notification = array(
            'message' => 'Periode Inserted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('periode.view')->with($notification);
    }

    public function MasterPeriodeEdit($id) {
        $periode = MstPeriode::find($id);
        return view('admin.master.periode_master_edit', compact('periode'));
    }

    public function MasterPeriodeUpdate(Request $request) {
        $periode_id = $request->id;

        MstPeriode::find($periode_id)->update([            
            'periode' => strtoupper($request->periode),
            'awal' => $request->awal,
            'akhir' => $request->akhir,
        ]);
       
        $notification = array(
            'message' => 'Periode Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('periode.view')->with($notification);
    }

    public function MasterPeriodeDelete($id) {
        $item = MstPeriode::find($id);

        MstPeriode::find($id)->delete();

        $notification = array(
            'message' => 'Periode Deleted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }
    
}

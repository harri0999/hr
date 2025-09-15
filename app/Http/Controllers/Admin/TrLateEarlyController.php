<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MstEmployee;
use App\Models\TrLateEarlyReq;
use App\Models\MstBranch;

class TrLateEarlyController extends Controller
{
    public function TrLateEarlyView() {
        $employee = MstEmployee::latest()->get();
        $late = TrLateEarlyReq::orderBy('id', 'DESC')->latest()->get();
        return view('admin.trx.late_view', compact('late', 'employee'));
    }

    public function TrLateEarlyAdd() {
        $branch = MstBranch::latest()->get();
        $employee = MstEmployee::latest()->get();  
        return view('admin.trx.late_add', compact('branch', 'employee'));
    }

    public function TrLateEarlyStore(Request $request) 
    {
        TrLateEarlyReq::create([
            'id_branch' =>10,
            'id_empl' => $request->empl_id,
            'tanggal' => $request->tanggal,
            'lateEarly' => $request->lateEarly,            
            'note' => $request->note,
            'created_at' => now(), 
        ]);

        $notification = array(
            'message' => 'LateIn/EarlyOut Request Inserted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('trLateEarly.view')->with($notification);
    }

    public function TrLateEarlyEdit($id) {
        $branch = MstBranch::latest()->get();
        $employee = MstEmployee::latest()->get();
        $late = TrLateEarlyReq::find($id);

        return view('admin.trx.late_edit', compact('late', 'employee'));
    }

    public function TrLateEarlyUpdate(Request $request) {
        $late_id = $request->id;

        TrLateEarlyReq::find($late_id)->update([
            'id_branch' => 10,
            'id_empl' => $request->empl_id,            
            'tanggal' => $request->tanggal,
            'lateEarly' => $request->lateEarly,
            'note' => $request->note,
            'created_at' => now(), 
        ]);

        $notification = array(
            'message' => 'LateIn / EarlyOut Request Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('trLateEarly.view')->with($notification);
    }

    public function TrLateEarlyDelete($id) {
        TrLateEarlyReq::find($id)->delete();

        $notification = array(
            'message' => 'LateIn / EarlyOut Request Deleted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

}

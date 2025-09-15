<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MstEmployee;
use App\Models\TrLeave;
use App\Models\MstBranch;

class TrLeaveController extends Controller
{
    public function TrLeaveView() {
        $employee = MstEmployee::latest()->get();
        $leave = TrLeave::orderBy('id', 'DESC')->latest()->get();
        return view('admin.trx.leave_view', compact('leave', 'employee'));
    }

    public function TrLeaveAdd() {
        $branch = MstBranch::latest()->get();
        $employee = MstEmployee::latest()->get();
        return view('admin.trx.leave_add', compact('branch', 'employee'));
    }

    public function TrLeaveStore(Request $request) 
    {
        TrLeave::create([
            'id_branch' =>10,
            'id_empl' => $request->empl_id,
            'from' => $request->from,
            'to' => $request->to,
            'leavecode' => $request->leavecode,            
            'note' => $request->note,
            'created_at' => now(), 
        ]);

        // $employee_id = $employee->id;

        $notification = array(
            'message' => 'Leave Request Inserted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('trLeave.view')->with($notification);
    }

    public function TrLeaveEdit($id) {
        $branch = MstBranch::latest()->get();
        $employee = MstEmployee::latest()->get();
        $leave = TrLeave::find($id);

        return view('admin.trx.leave_edit', compact('leave', 'employee'));
    }

    public function TrLeaveUpdate(Request $request) {
        $leave_id = $request->id;

        TrLeave::find($leave_id)->update([
            'id_branch' => 10,
            'id_empl' => $request->empl_id,            
            'from' => $request->from,
            'to' => $request->to,
            'leavecode' => $request->leavecode,
            'note' => $request->note,
            'created_at' => now(), 
        ]);

        // $employee_id = $employee->id;

        $notification = array(
            'message' => 'Leave Request Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('trLeave.view')->with($notification);
    }

    public function TrLeaveDelete($id) {
        TrLeave::find($id)->delete();

        $notification = array(
            'message' => 'Leave Request Deleted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }
}

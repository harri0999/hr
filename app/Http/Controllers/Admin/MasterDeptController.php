<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MstDept;

class MasterDeptController extends Controller
{
    public function MasterDeptView() {
        $dept = MstDept::orderBy('dept_name')->latest()->get();
        return view('admin.master.dept_master_view', compact('dept'));
    }

    public function MasterDeptAdd() {
        return view('admin.master.dept_master_add');
    }

    public function MasterDeptStore(Request $request) {
        MstDept::create([
            'dept_name' => strtoupper($request->dept_name),
        ]);
       
        $notification = array(
            'message' => 'Department Inserted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('dept.view')->with($notification);
    }

    public function MasterDeptEdit($id) {
        $dept = MstDept::find($id);
        return view('admin.master.dept_master_edit', compact('dept'));
    }

    public function MasterDeptUpdate(Request $request) {
        $dept_id = $request->id;

        MstDept::find($dept_id)->update([
            'dept_name' => strtoupper($request->dept_name),
        ]);
       
        $notification = array(
            'message' => 'Department Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('dept.view')->with($notification);
    }

    public function MasterDeptDelete($id) {
        $item = MstDept::find($id);

        MstDept::find($id)->delete();

        $notification = array(
            'message' => 'Department Deleted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MstBranch;

class MasterBranchController extends Controller
{
    public function MasterBranchView() {
        $branch = MstBranch::orderBy('braco')->latest()->get();
        return view('admin.master.branch_master_view', compact('branch'));
    }

    public function MasterBranchAdd() {
        return view('admin.master.branch_master_add');
    }
    
    public function MasterBranchStore(Request $request) {
        MstBranch::create([
            'braco' => strtoupper($request->braco),
            'branch_name' => strtoupper($request->branch_name),
            'address' => $request->address,
            'email' => strtolower($request->email),
            'phone' => $request->phone,
        ]);
       
        $notification = array(
            'message' => 'Branch Inserted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('branch.view')->with($notification);
    }

    public function MasterBranchEdit($id) {
        $branch = MstBranch::find($id);
        return view('admin.master.branch_master_edit', compact('branch'));
    }

    public function MasterBranchUpdate(Request $request) {
        $branch_id = $request->id;

        MstBranch::find($branch_id)->update([
            'braco' => strtoupper($request->braco),
            'branch_name' => strtoupper($request->branch_name),
            'address' => $request->address,
            'email' => strtolower($request->email),
            'phone' => $request->phone,
        ]);
       
        $notification = array(
            'message' => 'Branch Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('branch.view')->with($notification);
    }

    public function MasterBranchDelete($id) {
        $item = MstBranch::find($id);

        MstBranch::find($id)->delete();

        $notification = array(
            'message' => 'Branch Deleted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);

    }
}

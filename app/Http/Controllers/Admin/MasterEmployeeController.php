<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\MstBranch;
use App\Models\MstDept;
use App\Models\MstGrade;
use App\Models\MstEmployee;
use Carbon\Carbon;

class MasterEmployeeController extends Controller {
    public function MasterEmployeeView() {
        $employee = MstEmployee::orderBy('employee_name')->latest()->get();
        return view('admin.master.employee_master_view', compact('employee'));
    }

    public function MasterEmployeeAdd() {
        $branch = MstBranch::latest()->get();
        $dept = MstDept::latest()->get();
        $grade = MstGrade::latest()->get();
        return view('admin.master.employee_master_add', compact('branch', 'dept', 'grade'));
    }

    public function MasterEmployeeStore(Request $request) {
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.';
            $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(300,300)->save(public_path('upload/employee_images/'.$name_gen));
            $save_url = 'upload/employee_images'.$name_gen;
        }

        MstEmployee::create([
            'branch_id' => $request->branch_id,
            'dept_id' => $request->dept_id,
            'grade_id' => $request->grade_id,
            'nip' => $request->nip,
            'nik' => $request->nik,
            'employee_name' => strtoupper($request->employee_name),
            'address' => $request->address,
            'email' => strtolower($request->email),
            'phone' => $request->phone,
            'jabatan' => strtoupper($request->jabatan),
            'pendidikan' => strtoupper($request->pendidikan),
            'tmptlahir' => strtoupper($request->tmptlahir),
            'tgllahir' => $request->tgllahir,
            'kelamin' => $request->kelamin,
            'tglmasuk' => $request->tglmasuk,
            'status' => '1',
            'created_at' => now(), 
        ]);

        // $employee_id = $employee->id;

        $notification = array(
            'message' => 'Employee Inserted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('employee.view')->with($notification);
    }

    public function MasterEmployeeEdit($id) {
        $branch = MstBranch::latest()->get();
        $dept = MstDept::latest()->get();
        $grade = MstGrade::latest()->get();

        $employee = MstEmployee::find($id);

        return view('admin.master.employee_master_edit', compact('branch', 'dept', 'grade', 'employee'));
    }

      public function MasterEmployeeUpdate(Request $request) {
        $emplo_id = $request->id;

        MstEmployee::find($emplo_id)->update([
            'branch_id' => $request->branch_id,
            'dept_id' => $request->dept_id,
            'grade_id' => $request->grade_id,
            'nip' => $request->nip,
            'nik' => $request->nik,            
            'employee_name' => strtoupper($request->employee_name),
            'address' => $request->address,
            'email' => strtolower($request->email),
            'phone' => $request->phone,
            'jabatan' => strtoupper($request->jabatan),
            'pendidikan' => strtoupper($request->pendidikan),
            'tmptlahir' => strtoupper($request->tmptlahir),
            'tgllahir' => $request->tgllahir,
            'kelamin' => $request->kelamin,
            'tglmasuk' => $request->tglmasuk,
            'status' => '1',
            'created_at' => now(), 
        ]);

        // $employee_id = $employee->id;

        $notification = array(
            'message' => 'Employee Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('employee.view')->with($notification);
    }

    public function MasterEmployeeDelete($id) {
        MstEmployee::find($id)->delete();

        $notification = array(
            'message' => 'Employee Deleted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function changeStatus(Request $request) {
        $employee = MstEmployee::find($request->employee_id);
        $employee->status = $request->status;
        $employee->save();

        return response()->json(['success' => 'Status Change Successfully']);

    }

}

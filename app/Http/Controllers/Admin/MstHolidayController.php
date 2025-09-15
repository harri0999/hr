<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MstHoliday;


class MstHolidayController extends Controller
{
    public function MasterHolidayView() {
        $holiday = MstHoliday::orderBy('holiday_name')->latest()->get();
        return view('admin.master.holiday_master_view', compact('holiday'));
    }

    public function MasterHolidayAdd() {
        return view('admin.master.holiday_master_add');
    }

    public function MasterHolidayStore(Request $request) {
        MstHoliday::create([
            'hdate' => $request->holiday_date,
            'holiday_name' => strtoupper($request->holiday_name),
        ]);
       
        $notification = array(
            'message' => 'Holiday Inserted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('holiday.view')->with($notification);
    }

    public function MasterHolidayEdit($id) {
        $holiday = MstHoliday::find($id);
        return view('admin.master.holiday_master_edit', compact('holiday'));
    }

    public function MasterHolidayUpdate(Request $request) {
        $holiday_id = $request->id;

        MstHoliday::find($holiday_id)->update([
            'hdate' => $request->holiday_date,
            'holiday_name' => strtoupper($request->holiday_name),
        ]);
       
        $notification = array(
            'message' => 'Holiday Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('holiday.view')->with($notification);
    }

    public function MasterHolidayDelete($id) {
        $item = MstHoliday::find($id);

        MstHoliday::find($id)->delete();

        $notification = array(
            'message' => 'Holiday Deleted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }
}

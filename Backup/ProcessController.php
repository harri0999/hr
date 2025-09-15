<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MstPeriode;
use App\Models\MstBranch;
use App\Models\TrAbsensi;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProcessController extends Controller
{
    public function ProcessAtt() {
        $periode = MstPeriode::latest()->get();
        $branch = MstBranch::latest()->get();
    
        return view('admin.trx.process_att', compact('periode', 'branch')); 
    }

    public function ProcessStore(Request $request) {
        // TrAbsensi::create([
            // 'branch_id' =>10,
            // 'empl_id' => $request->empl_id,
            // 'tanggal' => $request->from,
            // 'dutyOn' => $request->to,
            // 'dutyOff' => $request->leavecode,            
            // 'lateIn' => $request->note,
            // 'earlyOut' => $request->note,
            // 'overTime' => $request->note,
            // 'dayOffOT' => $request->note,
            // 'totLate' => $request->note,
            // 'totEarly' => $request->note,
            // 'totOverTime' => $request->note,
            // 'totDayOffOT' => $request->note,
            // 'kdAbsen' => $request->note,
            // 'keterangan' => $request->note,
            // 'ketLate' => $request->note,
        //     'created_at' => now(), 
        // ]);

        $startDate = Carbon::create(2025, 5, 1)->startOfDay();
        $endDate   = Carbon::create(2025, 5, 31)->endOfDay();

        // generate semua tanggal bulan ini
        $dates = [];
        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            $dates[] = $date->format('Y-m-d');
        }
        
        $data = DB::table('checkinout as c')
        ->join('mst_employees as e', 'e.oldID', '=', 'c.empl_id')
        ->select(
            'e.id',
            'e.employee_name',
            DB::raw('DATE(c.checktime) as tanggal'),
            DB::raw("
                CASE 
                    WHEN MIN(c.checktime) = MAX(c.checktime) 
                        AND TIME(MIN(c.checktime)) >= '12:00:00'
                    THEN NULL
                    ELSE MIN(CASE WHEN TIME(c.checktime) < '12:00:00' THEN c.checktime END)
                END as waktu_awal
            "),
            DB::raw("
                CASE 
                    WHEN MIN(c.checktime) = MAX(c.checktime) 
                        AND TIME(MAX(c.checktime)) < '12:00:00'
                    THEN NULL
                    ELSE MAX(CASE WHEN TIME(c.checktime) >= '12:00:00' THEN c.checktime END)
                END as waktu_akhir
            "),
            // // overtime dalam detik
            // DB::raw("
            //     CASE 
            //         WHEN MAX(CASE WHEN TIME(c.checktime) >= '12:00:00' THEN c.checktime END) > CONCAT(DATE(c.checktime), ' 16:30:00')
            //         THEN TIME_TO_SEC(TIMEDIFF(
            //             MAX(CASE WHEN TIME(c.checktime) >= '12:00:00' THEN c.checktime END), 
            //             CONCAT(DATE(c.checktime), ' 16:30:00')
            //         ))
            //         ELSE 0
            //     END as overtime_detik
            // "),
        )
        ->groupBy('e.id', 'e.employee_name', 'e.dept_id', DB::raw('DATE(c.checktime)'))
        ->whereBetween('c.checktime', [$startDate, $endDate])
        ->orderBy('e.employee_name')
        ->orderBy(DB::raw('DATE(c.checktime)'))->get();
            
        $notification = array(
            'message' => 'Process Attendance Completed',
            'alert-type' => 'success'
        ); 
        return view('admin.trx.absensi', compact('data'));
    }
}

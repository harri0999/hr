<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MstBranch;
use App\Models\MstPeriode;
use App\Models\TrAbsensi;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function attByEmployee() {
        $periode = MstPeriode::latest()->get();
        $branch = MstBranch::latest()->get();
    
        return view('admin.reports.rpt_byEmployee', compact('periode', 'branch')); 
    }

    public function reportPdf(Request $request) {
        $absensi = DB::table('tr_absensi')
        ->where('branch_id', $request->branch_id)
        ->where('periode', $request->periode)
        ->orderBy('tanggal')
        ->get()
        ->groupBy('empl_id');
    
        // hitung total per karyawan
        $totals = [];
        foreach ($absensi as $empl_id => $rows) {
            $totalLateIn = 0;
            $totalEarlyOut = 0;
            $totalOvertime = 0;
            $totalDayoffOT = 0;

            foreach ($rows as $row) {
                $totalLateIn   += $row->totLateIn ?? 0;
                $totalEarlyOut += $row->totEarlyOut ?? 0;
                $totalOvertime += $row->totOverTime ?? 0;
                $totalDayoffOT += $row->totDayOffOT ?? 0;
            }

            // ubah ke H:i:s
            $totals[$empl_id] = [
                'latein'    => $totalLateIn >0 ? gmdate('H:i:s', $totalLateIn) : '',
                'earlyout'  => $totalEarlyOut > 0 ? gmdate('H:i:s', $totalEarlyOut) : '',
                'overtime'  => $totalOvertime > 0 ? gmdate('H:i:s', $totalOvertime) : '',
                'dayoffOT'  => $totalDayoffOT > 0 ? gmdate('H:i:s', $totalDayoffOT) : '',
            ];
        }

        $pdf = Pdf::loadView('admin.reports.absensi_pdf', compact('absensi', 'totals'))
            ->setPaper('A4', 'landscape'); 
            
        // return $pdf->download('laporan_absensi_'.$request->periode.'.pdf');
        return $pdf->stream('laporan_absensi_'.$request->periode.'.pdf');
        
    }

}

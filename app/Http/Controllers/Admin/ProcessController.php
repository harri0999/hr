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

        // $month = $request->input('month', date('Y-m'));
        // $month = "2025-01";
        
        $month = substr($request->periode, 0, 4) . "-" . substr($request->periode, 4, 2);
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate   = Carbon::parse($month . '-01')->endOfMonth();

        // generate semua tanggal bulan ini
        $dates = [];
        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            $dates[] = $date->format('Y-m-d');
        }

        // ambil data absensi pegawai per tanggal
        $absensi = DB::table('checkinout as a')
            ->select(
                'a.empl_id',
                DB::raw('DATE(a.checktime) as tanggal'),
                DB::raw('MIN(a.checktime) as waktu_awal'),
                DB::raw('MAX(a.checktime) as waktu_akhir')
            )
            ->whereBetween(DB::raw('DATE(a.checktime)'), [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('a.empl_id', DB::raw('DATE(a.checktime)'))
            ->get();

        // Index absensi biar mudah diakses
        $rekap = [];
        foreach ($absensi as $row) {
            $rekap[$row->empl_id][$row->tanggal] = $row;
        }

        // ambil semua pegawai
        $pegawai = DB::table('mst_employees')->get();

        // hasil akhir
        $result = [];
        foreach ($pegawai as $p) {
            foreach ($dates as $tgl) {
                $row = $rekap[$p->oldID][$tgl] ?? null;

                $waktu_awal = $row?->waktu_awal;
                $waktu_akhir = $row?->waktu_akhir;

                // aturan bila hanya 1x absen
                if ($waktu_awal && $waktu_awal == $waktu_akhir) {
                    if (Carbon::parse($waktu_awal)->format('H:i:s') < '12:00:00') {
                        $waktu_akhir = null;
                    } else {
                        $waktu_awal = null;
                    }
                }

                // hitung lateIn 
                $latein_detik = 0;
                if ($waktu_awal && Carbon::parse($waktu_awal)->format('H:i:s') > '08:00:00') {
                    $latein_detik = Carbon::parse($waktu_awal)->diffInSeconds(Carbon::parse($tgl . ' 08:00:00'));
                }
                $latein_detik = abs($latein_detik);
                if ($latein_detik>0) {
                    $hours   = floor($latein_detik / 3600);
                    $minutes = floor(($latein_detik % 3600) / 60);
                    $seconds = $latein_detik % 60;
                    $lateinHMS = sprintf('%d:%02d:%02d', $hours, $minutes, $seconds);
                } else {
                    $lateinHMS = 0;
                }

                // hitung earlyOut 
                $earlyOut_detik = 0;
                if ($waktu_akhir && Carbon::parse($waktu_akhir)->format('H:i:s') < '16:30:00') {
                    $earlyOut_detik = Carbon::parse($waktu_akhir)->diffInSeconds(Carbon::parse($tgl . ' 16:30:00'));
                }
                if ($earlyOut_detik>0) {
                    $hours   = floor($earlyOut_detik / 3600);
                    $minutes = floor(($earlyOut_detik % 3600) / 60);
                    $seconds = $earlyOut_detik % 60;
                    $earlyOutHMS = sprintf('%d:%02d:%02d', $hours, $minutes, $seconds);
                } else {
                    $earlyOutHMS = 0;
                }

                // hitung overtime 
                $overtime_detik = 0;
                if ($waktu_akhir && Carbon::parse($waktu_akhir)->format('H:i:s') > '16:30:00') {
                    $overtime_detik = Carbon::parse($waktu_akhir)->diffInSeconds(Carbon::parse($tgl . ' 16:30:00'));
                }
                $overtime_detik = abs($overtime_detik);
                if ($overtime_detik>0) {
                    $hours   = floor($overtime_detik / 3600);
                    $minutes = floor(($overtime_detik % 3600) / 60);
                    $seconds = $overtime_detik % 60;
                    $overtimeHMS = sprintf('%d:%02d:%02d', $hours, $minutes, $seconds);
                } else {
                    $overtimeHMS = 0;
                }
                
                $result[] = [
                    'id' => $p->oldID,
                    'nama_pegawai' => $p->employee_name,
                    'departemen' => $p->dept_id,
                    'tanggal' => $tgl,
                    'waktu_awal' => $waktu_awal,
                    'waktu_akhir' => $waktu_akhir,
                    'lateIn' => $lateinHMS,                    
                    'earlyOut' => $earlyOutHMS,
                    'overTime' => $overtimeHMS,
                ];
            }
        }
            
        $notification = array(
            'message' => 'Process Attendance Completed',
            'alert-type' => 'success'
        ); 
        return view('admin.trx.absensi', compact('result', 'month'));
    }
}

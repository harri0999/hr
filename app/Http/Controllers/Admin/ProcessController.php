<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\TrLeave;
use Carbon\CarbonPeriod;
use App\Models\MstBranch;
use App\Models\TrAbsensi;
use App\Models\MstPeriode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ProcessController extends Controller
{
    public function ProcessAtt() {
        $periode = MstPeriode::latest()->get();
        $branch = MstBranch::latest()->get();
    
        return view('admin.trx.process_att', compact('periode', 'branch')); 
    }

    public function ProcessStore(Request $request) {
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
                DB::raw('MIN(a.checktime) as dutyOn'),
                DB::raw('MAX(a.checktime) as dutyOff')
            )
            ->whereBetween(DB::raw('DATE(a.checktime)'), [$startDate->toDateString(), $endDate->toDateString()])
            ->where('a.branch', $request->branch_id)
            ->groupBy('a.empl_id', DB::raw('DATE(a.checktime)'))
            ->get();

        // Index absensi biar mudah diakses
        $rekap = [];
        foreach ($absensi as $row) {
            $rekap[$row->empl_id][$row->tanggal] = $row;
        }

        // ambil semua pegawai
        $pegawai = DB::table('mst_employees')->where('branch_id', $request->branch_id)->get();
        
        // ambil data cuti/izin/dinas/sakit
        $leaves = DB::table('tr_leaves as l')
        ->join('mst_employees as e', 'l.id_empl', '=', 'e.id')
        ->select(
            'l.id_empl',
            'e.employee_name',
            'e.branch_id',
            'l.from',
            'l.to',
            'l.leavecode',
            'l.note as leave_desc',            
        )
        ->whereDate('l.from', '<=', $endDate->toDateString())
        ->whereDate('l.to', '>=', $startDate->toDateString())
        ->get();

        // ---- Expand cuti jadi per tanggal ----
        $expandedLeaves = collect();
        foreach ($leaves as $leave) {
            $periodeMulai = Carbon::parse($leave->from)->lt($startDate) ? $startDate : Carbon::parse($leave->from);
            $periodeAkhir = Carbon::parse($leave->to)->gt($endDate) ? $endDate : Carbon::parse($leave->to);
            $periode = CarbonPeriod::create($periodeMulai, $periodeAkhir);
         
            foreach ($periode as $tanggal) {
                $kode = ($tanggal->isSaturday() || $tanggal->isSunday()) ? 'LB' : $leave->leavecode;
                $expandedLeaves->push([
                    'empl_id'    => $leave->id_empl,
                    'tanggal'    => $tanggal->toDateString(),
                    'dutyOn'     => "0",
                    'dutyOff'    => "0",
                    'status'     => $kode,
                    'leave_desc' => $kode == $leave->leavecode ? $leave->leave_desc : null, 
                ]);
            }
        }

        // hasil akhir
        $result = [];
        foreach ($pegawai as $p) {
            foreach ($dates as $tgl) {
                $row = $rekap[$p->oldID][$tgl] ?? null;

                $dutyOn = $row?->dutyOn;
                $dutyOff = $row?->dutyOff;

                // aturan bila hanya 1x absen
                if ($dutyOn && $dutyOn == $dutyOff) {
                    if (Carbon::parse($dutyOn)->format('H:i:s') < '12:00:00') {
                        $dutyOff = "0";
                    } else {
                        $dutyOn = "0";
                    }
                }
               
                // hitung lateIn 
                $latein_detik = 0;
                if ($dutyOn && Carbon::parse($dutyOn)->format('H:i:s') > '08:00:00') {
                    $latein_detik = Carbon::parse($dutyOn)->diffInSeconds(Carbon::parse($tgl . ' 08:00:00'));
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
                if ($dutyOff && Carbon::parse($dutyOff)->format('H:i:s') < '16:30:00') {
                    $earlyOut_detik = Carbon::parse($dutyOff)->diffInSeconds(Carbon::parse($tgl . ' 16:30:00'));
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
                if ($dutyOff && Carbon::parse($dutyOff)->format('H:i:s') > '16:30:00') {
                    $overtime_detik = Carbon::parse($dutyOff)->diffInSeconds(Carbon::parse($tgl . ' 16:30:00'));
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

                // ambil hari libur nasional
                $holidays = DB::table('mst_holidays')
                    ->whereBetween('hdate', [$startDate->toDateString(), $endDate->toDateString()])
                    ->get();

                // index hari libur nasional biar cepat
                $holidayIndex = [];
                foreach ($holidays as $h) {
                    $holidayIndex[$h->hdate] = $h->holiday_name;
                }
           
                // index leave biar cepat diakses
                $leaveIndex = [];
                foreach ($expandedLeaves as $lv) {
                    $leaveIndex[$lv['empl_id']][$lv['tanggal']] = [
                        'status' => $lv['status'],
                         'desc'  => $lv['leave_desc'],
                    ];
                }
                // tentukan kode                               
                $kode = 'AB';
                $ket  = null;
                $hari = Carbon::parse($tgl)->dayOfWeek; // 0=minggu, 6=sabtu
                
                if (isset($leaveIndex[$p->id][$tgl])) {
                    // CT/IZ/SS/ST
                    $kode = $leaveIndex[$p->id][$tgl]['status'];
                    $ket  = $leaveIndex[$p->id][$tgl]['desc'];
                } elseif (isset($holidayIndex[$tgl])) {
                    // libur nasional
                    $kode = 'LN';
                    $ket  = $holidayIndex[$tgl]; // bisa null atau deskripsi
                } elseif ($hari == 0 || $hari == 6) {
                    // weekend
                    $kode = 'LB';
                } elseif ($dutyOn || $dutyOff) {
                    // hadir
                    $kode = 'HD';
                }
  
                // cari di lateIn/EarlyOut Req
                $requests = DB::table('tr_late_early_reqs')->get();
                // index biar cepat
                $requestIndex = [];
                foreach ($requests as $r) {
                    $requestIndex[$r->id_empl][$r->tanggal][] = [
                        'type'  => $r->lateEarly,        // latein / earlyout
                        'reason'=> $r->note,
                    ];
                }
                // cek override dari request latein/earlyout
                if (isset($requestIndex[$p->id][$tgl])) {
                    foreach ($requestIndex[$p->id][$tgl] as $req) {
                        if ($req['type'] === 'Late In') {
                            $lateinHMS = "0";
                            $latein_detik = 0;             
                        }
                        if ($req['type'] === 'Early Out') {
                            $earlyOutHMS = "0";
                            $earlyOut_detik = 0;
                        }
                        // tambahkan alasa$ket . ' | ' : '') . $req['reason'];
                    }
                }

                // default day-off overtime
                $dayoffOT_detik = 0;
                $dayoffOTHMS = "0";

                // cek day-off overtime
                if (in_array($kode, ['LB', 'LN']) && $dutyOn && $dutyOff) {
                    $overtimeHMS = 0;
                    $dayoffOT_detik = Carbon::parse($dutyOn)->diffInSeconds(Carbon::parse($dutyOff));
                    $dayoffOTHMS = gmdate("H:i:s", $dayoffOT_detik);
                }

                $result[] = [
                    'empl_id'        => $p->id,
                    'nama'           => $p->employee_name,
                    'tanggal'        => $tgl,
                    'dutyOn'         => $dutyOn,
                    'dutyOff'        => $dutyOff,
                    'lateIn'         => $lateinHMS,                    
                    'earlyOut'       => $earlyOutHMS,
                    'overTime'       => $overtimeHMS,
                    'dayoffOT'       => $dayoffOTHMS,
                    'kdAbsen'        => $kode,
                    'keterangan'     => $ket,
                    'totLateIn'      => $latein_detik,
                    'totEarlyOut'    => $earlyOut_detik,
                    'totOverTime'    => $overtime_detik,
                    'totDayOffOT'    => $dayoffOT_detik,
                    'branch_id'      => $request->branch_id,
                    'periode'        => $request->periode,
                    'created_at'     => now(), 
                ];
            }
        }

        // simpan ke DB
        DB::transaction(function () use ($result, $request, $startDate, $endDate) {
        DB::table('tr_absensi')
            ->where('branch_id', $request->branch_id)
            ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
            ->delete();

        DB::table('tr_absensi')->insert($result);
        });

        // return response()->json(['status' => 'success', 'total' => count($result)]);
            
        $notification = array(
            'message' => 'Process Attendance Completed',
            'alert-type' => 'success'
        ); 
        return view('admin.trx.absensi', compact('result', 'month'));
    }
}

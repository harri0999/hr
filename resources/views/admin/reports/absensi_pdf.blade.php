<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9px;
            color: #000;
        }        
        h2 {
            font-size: 14px;
            margin: 0 0 5px 0;
            text-align: center;
            font-weight: bold;
        }
        h3 {
            font-size: 13px;
            margin: 0 0 5px 0;
            text-align: left;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        th {
            background: #f0f0f0;
            font-size: 9px;
            text-align: center;
            padding: 4px;
            border: 1px solid #000;
        }
        td {
            font-size: 10px;
            padding: 1px;
            border: 1px solid #000;
            text-align: center;
        }
        .totals {
            margin-top: 5px;
            font-size: 9px;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
@foreach($absensi as $empl_id => $rows)
    @php
        $pegawai = $rows->first();
        // helper convert h:m:s to seconds
        if (!function_exists('hmsToSeconds')) {
            function hmsToSeconds($hms) {
                list($hours, $minutes, $seconds) = explode(':', $hms);
                return ($hours * 3600) + ($minutes * 60) + $seconds;
            }
        }
        $totalLate   = 0;
        $totalEarly  = 0;
        $totalOT     = 0;
        $totalDayoff = 0;
    @endphp
    <h2>LAPORAN ABSENSI KARYAWAN</h2>
    <h3>{{ $pegawai->nama }} </h3>
    <table>
        <thead>
            <tr>
                <th width="10%">Date</th>
                <th width="10%">In</th>
                <th width="10%">Out</th>
                <th width="10%">Late In</th>
                <th width="10%">Early Out</th>
                <th width="10%">Overtime</th>
                <th width="10%">Dayoff OT</th>
                <th width="5%">Code</th>
                <th width="25%">Note</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $r)
                <tr>
                    <td>{{ date('d-m-Y', strtotime($r->tanggal)); }}</td>
                    <td>{{ ($r->dutyOn && $r->dutyOn != "00:00:00") ? $r->dutyOn : "" }}</td>
                    <td>{{ ($r->dutyOff && $r->dutyOff != "00:00:00") ? $r->dutyOff : "" }}</td>
                    <td style="color: red;">
                        {{ ($r->lateIn && $r->lateIn != "00:00:00") ? $r->lateIn : "" }}
                    </td>
                    <td style="color: red;">
                        {{ ($r->earlyOut && $r->earlyOut != "00:00:00") ? $r->earlyOut : "" }}
                    </td>
                    <td style="color: blue;">
                        {{ ($r->overTime && $r->overTime != "00:00:00") ? $r->overTime : "" }}
                    </td>
                    <td style="color: blue;">
                        {{ ($r->dayOffOT && $r->dayOffOT != "00:00:00") ? $r->dayOffOT : "" }}
                    </td>
                     <td 
                    @if($r->kdAbsen == 'AB') 
                        style="color:red; font-weight:bold;" 
                    @endif
                    >
                        {{ $r->kdAbsen }}
                    </td>
                    <td style="text-align:left;">&nbsp;{{ $r->keterangan }}</td>
                </tr>
                @php
                    $totalLate   += hmsToSeconds($r->lateIn);
                    $totalEarly  += hmsToSeconds($r->earlyOut);
                    $totalOT     += hmsToSeconds($r->overTime);
                    $totalDayoff += hmsToSeconds($r->dayOffOT);
                @endphp
            @endforeach
            <tr style="font-weight: bold; background-color: #f0f0f0;">
                <td colspan="3" align="right">TOTAL</td>
                <td>{{ $totals[$empl_id]['latein'] }}</td>
                <td>{{ $totals[$empl_id]['earlyout'] }}</td>
                <td>{{ $totals[$empl_id]['overtime'] }}</td>
                <td>{{ $totals[$empl_id]['dayoffOT'] }}</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <div class="page-break"></div>
@endforeach
</body>
</html>

@extends('admin.admin_dashboard')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Absensi</h4>

                        <div class="page-title-right">
                        
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">                        
                        <div class="card-body">
                            <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        {{-- <th>No</th> --}}
                                        <th>Nama</th>
                                        <th>Tanggal</th>
                                        <th>DutyOn</th>
                                        <th>DutyOff</th>
                                        <th>LateIn</th>
                                        <th>Early Out</th>
                                        <th>Over Time</th>
                                        <th>Kode</th>
                                        
                                        {{-- <th>LateIn</th> --}}
                                        {{-- <th>EarlyOut</th> --}}
                                        {{-- <th>Keterangan</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($result as $row) 
                                    <tr>
                                        {{-- <td>{{ $key+1 }}</td>   --}}
                                        {{-- <td>{{ $item->employee_name }}</td> 
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d') }}</td>                  
                                        <td>{{ $item->waktu_awal ? \Carbon\Carbon::parse($item->waktu_awal)->format('H:i:s') : '*' }}</td>
                                        <td>{{ $item->waktu_akhir ? \Carbon\Carbon::parse($item->waktu_akhir)->format('H:i:s') : '*' }}</td> --}}

                                        <td>{{ $row['nama_pegawai'] }}</td>                                        
                                        <td>{{ \Carbon\Carbon::parse($row['tanggal'])->format('d-m-Y') }}</td>
                                        <td>{{ $row['waktu_awal'] ? \Carbon\Carbon::parse($row['waktu_awal'])->format('H:i:s') : '-' }} </td>
                                        <td>{{ $row['waktu_akhir'] ? \Carbon\Carbon::parse($row['waktu_akhir'])->format('H:i:s') : '-' }} </td>
                                        <td>{{ $row['lateIn'] ? \Carbon\Carbon::parse($row['lateIn'])->format('H:i:s') : '-' }} </td>
                                        <td>{{ $row['earlyOut'] ? \Carbon\Carbon::parse($row['earlyOut'])->format('H:i:s') : '-' }} </td>
                                        <td>{{ $row['overTime'] ? \Carbon\Carbon::parse($row['overTime'])->format('H:i:s') : '-' }} </td>
                                        <td></td>
                                            
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row --> 

        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

<script type="text/javascript">
    $(function() {
        $('.toggle-class').change(function() {
            var status = $(this).prop('checked') == true ? 1 : 0; 
            var employee_id = $(this).data('id'); 
            
            $.ajax({
                type: "GET",
                dataType: "json",
                url: '/changeStatus',
                data: {'status': status, 'employee_id': employee_id},
                success: function(data){
                //     var sts = document.getElementById('sts').innerText;
                //     if(status = "1"){
                //         document.getElementById('sts').innerHTML = "Active";
                //     }
                //     else if(status = "0"){
                //         document.getElementById('sts').innerHTML = "InActive";
                //     }
                // // console.log(data.success)
                // Start Message 

                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    icon: 'success', 
                    showConfirmButton: false,
                    timer: 3000 
                })
                if ($.isEmptyObject(data.error)) {                    
                    Toast.fire({
                    type: 'success',
                    title: data.success, 
                    })
                }else{                
                    Toast.fire({
                        type: 'error',
                        title: data.error, 
                        })
                    }
                }
            });
        })
    })
</script>
 
@endsection
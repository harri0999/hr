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
                        <h4 class="mb-sm-0 font-size-18">Employee Master</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <a href="{{ route('employee.add') }}" class="btn btn-primary waves-effect waves-light">Add Employee</a>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">                        
                        <div class="card-body">
                            <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIP</th>
                                        <th>Nama</th>
                                        <th>Departemen</th>
                                        <th>Jabatan</th>
                                        <th>Tgl Masuk</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($employee as $key=>$item) 
                                    <tr>
                                        <td>{{ $key+1 }}</td>                              
                                        <td>{{ $item->nip }}</td>
                                        <td>{{ $item->employee_name }}</td>
                                        <td>{{ $item['dept']['dept_name'] }}</td>       
                                        <td>{{ $item->jabatan }}</td>
                                        <td>{{ $item->tglmasuk }}</td>
                                        <td id="sts"> 
                                            @if ($item->status == 1)
                                            <span class="text-success"><b>Active</b></span>
                                            @else
                                            <span class="text-danger"><b>InActive</b></span>
                                            @endif
                                        </td>
                                
                                        <td>
                                            <a href="{{ route('employee.edit',$item->id) }}" class="btn btn btn-info waves-effect waves-light"><i class="fas fa-edit"></i></a>
                                            <a href="{{ route('employee.delete',$item->id) }}" class="btn btn btn-danger waves-effect waves-light" id="delete"><i class="fas fa-trash"></i></a>
                                            <input data-id="{{$item->id}}" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger" data-toggle="toggle" data-on="Active" data-off="Inactive" {{ $item->status ? 'checked' : '' }}>
                                        </td>                                        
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
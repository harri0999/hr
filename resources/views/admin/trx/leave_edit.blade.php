@extends('admin.admin_dashboard')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Edit Leave Request</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-lg-12">
                <div class="card-body p-4">
                    <form id="myForm" action="{{ route('trLeave.update') }}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{ $leave->id }}">
                        <div class="row">
                            <div class="col-xl-4 col-md-4">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Nama Karyawan</label>
                                    <select class="form-select" name="empl_id">
                                        <option>Select</option>
                                        @foreach ($employee as $empl)
                                            {{-- <option value="{{ $gol->id }}"  {{ $gol->id == $employee->grade_id ? 'selected' : '' }}>{{ $gol->grade_name }}</option> --}}
                                            <option value="{{ $empl->id }}"  {{ $empl->id == $leave->id_empl ? 'selected' : '' }}>{{ $empl->employee_name }}</option>
                                        @endforeach    
                                    </select>
                                </div>                           
                            </div>                     
                            <div class="col-xl-2 col-md-2">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Leave Code</label>
                                    <select class="form-select" name="leavecode">
                                        <option value="{{ $leave->leavecode }}">{{ $leave->leavecode }}</option>
                                        <option>CT</option>
                                        <option>IZ</option>
                                        <option>DL</option>
                                        <option>SS</option>
                                        <option>ST</option>                                       
                                    </select>
                                </div>                           
                            </div>
                        </div>
                        <div class="row">     
                            <div class="col-xl-3 col-md-4">                                                        
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Dari</label>
                                    <input class="form-control" value="{{ $leave->from }}" name="from" type="date" value="" id="example-text-input">
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-4">                                                        
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Sampai</label>
                                    <input class="form-control" value="{{ $leave->to }}" name="to" type="date" value="" id="example-text-input">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-md-6">                                                        
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Keterangan</label>
                                    <input class="form-control" name="note" value="{{ $leave->note }}" type="text" value="" id="example-text-input" style="text-transform:uppercase">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mt-3 mt-lg-0">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">Save</button>
                                <a class="btn btn-danger waves-effect waves-light" href="{{ route('trLeave.view') }}">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- end col -->

        </div>
        <!-- end row -->
        
    </div> <!-- container-fluid -->
</div>

<script type="text/javascript">
    $(document).ready(function(){
        $('#image').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#showImage').attr('src',e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                empl_id: {
                    required : true,
                },
                from: {
                    required : true,
                }, 
                to: {
                    required : true,
                }, 
            },
            messages :{                
                empl_id: {
                    required : 'Please Enter Employee',
                }, 
                from: {
                    required : 'Please Enter Beginning Date',
                }, 
                to: {
                    required : 'Please Enter Ending Date',
                }, 
            },
            errorElement : 'span', 
            errorPlacement: function (error,element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight : function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight : function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });    
</script>
@endsection
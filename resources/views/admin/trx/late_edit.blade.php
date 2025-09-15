@extends('admin.admin_dashboard')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Edit LateIn / Early Out Request</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-lg-12">
                <div class="card-body p-4">
                    <form id="myForm" action="{{ route('trLateEarly.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-xl-4 col-md-4">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Nama Karyawan</label>
                                    <select class="form-select" name="empl_id">
                                        <option>Select</option>
                                        @foreach ($employee as $empl)
                                            {{-- <option value="{{ $empl->id }}">{{ $empl->employee_name }}</option> --}}
                                            <option value="{{ $empl->id }}" {{ $empl->id == $late->id_empl ? 'selected' : '' }}>{{ $empl->employee_name }}</option>
                                        @endforeach    
                                    </select>
                                </div>                           
                            </div>                     
                        </div>
                        <div class="row">
                            <div class="col-xl-2 col-md-2">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Late In / Early Out</label>
                                    <select class="form-select" name="lateEarly">
                                        <option value="Late In" {{ $late->lateEarly == 'Late In' ? 'selected' : '' }}>Late In</option>
                                        <option value="Early Out" {{ $late->lateEarly == 'Early Out' ? 'selected' : '' }}>Early Out</option>
                                    </select>
                                </div>                           
                            </div>
                        </div>
                        <div class="row">     
                            <div class="col-xl-3 col-md-4">                                                        
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Tanggal</label>
                                    <input class="form-control" value="{{ $late->tanggal }}" name="tanggal" type="date" value="" id="example-text-input">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-md-6">                                                        
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Keterangan</label>
                                    <input class="form-control" name="note" value="{{ $late->note }}" type="text" value="" id="example-text-input" style="text-transform:uppercase">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mt-3 mt-lg-0">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">Save</button>
                                <a class="btn btn-danger waves-effect waves-light" href="{{ route('trLateEarly.view') }}">Cancel</a>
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
                tanggal: {
                    required : true,
                }, 
                note: {
                    required : true,
                }, 
            },
            messages :{                
                empl_id: {
                    required : 'Please Enter Employee',
                }, 
                tanggal: {
                    required : 'Please Enter Date',
                }, 
                note: {
                    required : 'Please Enter Note',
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
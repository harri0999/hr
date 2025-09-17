@extends('admin.admin_dashboard')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Process Attendance</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-lg-12">
                <div class="card-body p-4">
                    <form id="myForm" action="{{ route('process.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-xl-2 col-md-2">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Periode</label>
                                     <select class="form-select" name="periode" id="periode">
                                        <option>Select</option>
                                        @foreach ($periode as $per)
                                            <option value="{{ $per->periode }}">{{ $per->periode }}</option>
                                        @endforeach    
                                    </select>
                                </div>                           
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Cabang</label>
                                    <select name="branch_id" id="branch_id" class="form-select">
                                        <option>Select</option>
                                        @foreach ($branch as $cab)
                                            <option value="{{ $cab->id }}">{{ $cab->branch_name }}</option>
                                        @endforeach 
                                    </select>
                                </div>                           
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="mt-3 mt-lg-0">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">Process</button>
                                <a class="btn btn-danger waves-effect waves-light" href="{{ route('admin.dashboard') }}">Cancel</a>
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
document.getElementById("myForm").addEventListener("submit", function(e) {
    const periode = document.getElementById("periode").value;
    const branch  = document.getElementById("branch_id").value;

    if (periode === "Select" || periode === "") {
        e.preventDefault();
        alert("Pilih Periode !!");
        return;
    }

    if (branch === "Select" || branch === "") {
        e.preventDefault();
        alert("Pilih Cabang !!");
        return;
    }
});
</script>

{{-- <script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                periode: {
                    required : true,
                },
                branch_id: {
                    required : true,
                }, 
            },
            messages :{                
                periode: {
                    required : 'Please Enter Periode',
                }, 
                branch_id: {
                    required : 'Please Enter Branch',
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
</script> --}}
@endsection
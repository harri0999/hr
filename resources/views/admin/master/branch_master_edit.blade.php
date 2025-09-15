@extends('admin.admin_dashboard')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Edit Branch</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card-body p-4">
                        <form id="myForm" action="{{ route('branch.update') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name='id' value="{{ $branch->id }}">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group mb-3">
                                        <label for="example-text-input" class="form-label">Branch Code</label>
                                        <input class="form-control" name="braco" value="{{ $branch->braco }}" type="text" value="{{ $branch->braco }}" id="braco" style="text-transform:uppercase">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="example-text-input" class="form-label">Branch Name</label>
                                        <input class="form-control" name="branch_name" value="{{ $branch->branch_name }}" type="text" value="" id="example-text-input" style="text-transform:uppercase">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="example-text-input" class="form-label">Address</label>
                                        <input class="form-control" name="address" value="{{ $branch->address }}"type="text" value="" id="example-text-input">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="example-text-input" class="form-label">Email</label>
                                        <input class="form-control" name="email" value="{{ $branch->email }}" type="email" value="" id="example-text-input" style="text-transform:lowercase">
                                    </div>
                                    <div class="mb-3">
                                        <label for="example-text-input" class="form-label">Phone</label>
                                        <input class="form-control" name="phone" value="{{ $branch->phone }}" type="text" value="" id="example-text-input">
                                    </div>                                    
                                    <div class="mt-3 mt-lg-0">
                                        <div class="mb-4">
                                            <button type="submit" class="btn btn-primary waves-effect waves-light">Save</button>
                                            <a class="btn btn-danger waves-effect waves-light" href="{{ route('branch.view') }}">Cancel</a>
                                        </div>
                                    </div>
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
        $(document).ready(function (){
            $('#myForm').validate({
                rules: {
                    braco: {
                        required : true,
                        maxlength: 6
                    },
                    branch_name: {
                        required : true,
                    }, 
                },
                messages :{
                    braco: {
                        required : 'Please Enter Branch Code',
                    },
                    branch_name: {
                        required : 'Please Enter Branch Name',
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
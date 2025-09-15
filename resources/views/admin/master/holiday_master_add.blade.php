@extends('admin.admin_dashboard')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Add Holiday</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-lg-12">
                <div class="card-body p-4">
                    <form id="myForm" action="{{ route('holiday.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6">
                                <div>
                                    <div class="form-group mb-3">
                                        <label for="example-text-input" class="form-label">Date</label>
                                        <input class="form-control" name="holiday_date" type="date" value="" id="example-text-input" style="text-transform:uppercase">
                                    </div>                                    
                                    <div class="form-group mb-3">
                                        <label for="example-text-input" class="form-label">Holiday Name</label>
                                        <input class="form-control" name="holiday_name" type="text" value="" id="example-text-input" style="text-transform:uppercase">
                                    </div>
                                    <div class="mt-3 mt-lg-0">
                                        <div class="mb-4">
                                            <button type="submit" class="btn btn-primary waves-effect waves-light">Save</button>
                                        <a class="btn btn-danger waves-effect waves-light" href="{{ route('holiday.view') }}">Cancel</a>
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
                holiday_date: {
                    required : true,
                },
                holiday_name: {
                    required : true,
                }, 
            },
            messages :{                
                holiday_date: {
                    required : 'Please Enter Holiday Date',
                }, 
                holiday_name: {
                    required : 'Please Enter Holiday Name',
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
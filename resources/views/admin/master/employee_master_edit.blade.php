@extends('admin.admin_dashboard')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Edit Employee</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-body p-4">
                    <form id="myForm" action="{{ route('employee.update') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $employee->id }}">
                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Cabang</label>
                                    <select class="form-select" name="branch_id">
                                        <option>Select</option>
                                        @foreach ($branch as $cab)
                                            <option value="{{ $cab->id }}" {{ $cab->id == $employee->branch_id ? 'selected' : '' }}>{{ $cab->branch_name }}</option>
                                        @endforeach    
                                    </select>
                                </div>                           
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Departemen</label>
                                    <select class="form-select" name="dept_id">
                                        <option>Select</option>
                                        @foreach ($dept as $dep)
                                            <option value="{{ $dep->id }}"  {{ $dep->id == $employee->dept_id ? 'selected' : '' }}>{{ $dep->dept_name }}</option>
                                        @endforeach    
                                    </select>
                                </div>                           
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Golongan</label>
                                    <select class="form-select" name="grade_id">
                                        <option>Select</option>
                                        @foreach ($grade as $gol)
                                            <option value="{{ $gol->id }}"  {{ $gol->id == $employee->grade_id ? 'selected' : '' }}>{{ $gol->grade_name }}</option>
                                        @endforeach    
                                    </select>
                                </div>                           
                            </div>                            
                            <div class="col-xl-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Jabatan</label>
                                    <input class="form-control" name="jabatan" type="text" value="{{ $employee->jabatan }}" id="example-text-input" style="text-transform:uppercase">
                                </div>                            
                            </div>
                        </div>
                        <div class="row">                            
                            <div class="col-xl-4 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Nama</label>
                                    <input class="form-control" name="employee_name" type="text" value="{{ $employee->employee_name }}" id="example-text-input" style="text-transform:uppercase">
                                </div>                            
                            </div>
                            <div class="col-xl-2 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">No. Pegawai</label>
                                    <input class="form-control" name="nip" type="text" value="{{ $employee->nip }}" id="example-text-input" style="text-transform:uppercase">
                                </div>                            
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">NIK</label>
                                    <input class="form-control" name="nik" type="text" value="{{ $employee->nik }}" id="example-text-input" style="text-transform:uppercase">
                                </div>                            
                            </div>
                             <div class="col-xl-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Foto Karyawan</label>
                                    <input class="form-control" name="photo" type="file" id="image">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-md-8">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Alamat</label>
                                    <input class="form-control" name="address" type="text" value="{{ $employee->address }}" id="example-text-input" style="text-transform:uppercase">
                                </div>                            
                            </div>
                            <div class="col-xl-3 col-md-4">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Telpon/HP</label>
                                    <input class="form-control" name="phone" type="text" value="{{ $employee->phone }}" id="example-text-input" style="text-transform:uppercase">
                                </div>                            
                            </div>
                            <div class="col-xl-3 col-md-6">                               
                                <div class="form-group mb-3">
                                    <img id="showImage" src="{{ (!empty($profileData->photo)) ? url('upload/branch_images/'.$profileData->photo) : url('upload/no_image.jpg') }}" alt="" class="p-1 bg-primary" width="110">
                                </div>                                
                            </div>
                        </div>
                        <div class="row">                        
                            <div class="col-xl-3 col-md-4">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Email</label>
                                    <input class="form-control" name="email" type="text" value="{{ $employee->email }}" id="example-text-input" style="text-transform:lowercase">
                                </div>                            
                            </div>
                            <div class="col-xl-3 col-md-4">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Pendidikan</label>
                                    <input class="form-control" name="pendidikan" type="text" value="{{ $employee->pendidikan }}" id="example-text-input" style="text-transform:uppercase">
                                </div>                            
                            </div>
                            <div class="col-xl-3 col-md-4">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Jenis Kelamin</label>
                                    <select class="form-select" name="kelamin">
                                        <option {{ $employee->kelamin == "Pria" ? 'selected' : "Wanita"}}>Pria</option>
                                        <option {{ $employee->kelamin == "Wanita" ? 'selected' : "Pria"}}>Wanita</option>
                                    </select>                  
                                </div>                            
                            </div>
                        </div>    
                        <div class="row">                        
                            <div class="col-xl-3 col-md-4">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Tempat Lahir</label>
                                    <input class="form-control" name="tmptlahir" type="text" value="{{ $employee->tmptlahir }}" id="example-text-input" style="text-transform:uppercase">
                                </div>                            
                            </div>
                            <div class="col-xl-3 col-md-4">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Tanggal Lahir</label>
                                    <input class="form-control" name="tgllahir" type="date" value="{{ $employee->tgllahir }}" id="example-text-input">
                                </div>                            
                            </div>
                                <div class="col-xl-3 col-md-4">
                                <div class="form-group mb-3">
                                    <label for="example-text-input" class="form-label">Tanggal Masuk</label>
                                    <input class="form-control" name="tglmasuk" type="date" value="{{ $employee->tglmasuk }}" id="example-text-input">
                                </div>                            
                            </div>                        
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-md-6">
                                <div class="mb-4">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Save</button>
                                    <a class="btn btn-danger waves-effect waves-light" href="{{ route('employee.view') }}">Cancel</a>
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
                branch_id: {
                        required : true,
                        maxlength: 6
                },
                dept_id: {
                    required : true,
                }, 
            },
            messages :{
                branch_id: {
                    required : 'Please Enter Branch Code',
                },                
                dept_id: {
                    required : 'Please Enter Department Name',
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
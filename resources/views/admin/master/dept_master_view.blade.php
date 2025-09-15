@extends('admin.admin_dashboard')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Departement Master</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <a href="{{ route('dept.add') }}" class="btn btn-primary waves-effect waves-light">Add Department</a>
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
                                        <th>Department Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($dept as $key=>$item) 
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $item->dept_name }}</td>
                                        <td>
                                            <a href="{{ route('dept.edit',$item->id) }}" class="btn btn-sm btn-info waves-effect waves-light">Edit</a>
                                            <a href="{{ route('dept.delete',$item->id) }}" class="btn btn-sm btn-danger waves-effect waves-light" id="delete">Del</a>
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

@endsection
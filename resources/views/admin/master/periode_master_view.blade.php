@extends('admin.admin_dashboard')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Periode Master</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <a href="{{ route('periode.add') }}" class="btn btn-primary waves-effect waves-light">Add Periode</a>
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
                                        <th>Periode</th>
                                        <th>Awal</th>
                                        <th>Akhir</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($periode as $key=>$item) 
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $item->periode }}</td>
                                        <td>{{ $item->awal }}</td>
                                        <td>{{ $item->akhir }}</td>
                                        <td>
                                            <a href="{{ route('periode.edit',$item->id) }}" class="btn btn-sm btn-info waves-effect waves-light">Edit</a>
                                            <a href="{{ route('periode.delete',$item->id) }}" class="btn btn-sm btn-danger waves-effect waves-light" id="delete">Del</a>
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
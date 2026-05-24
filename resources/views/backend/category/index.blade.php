@extends('backend.layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Setup Category</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="">Home</a></li>
                        <li class="breadcrumb-item active">All Categories</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    {{-- sweet alert --}}
    {{-- @include('sweetalert::alert') --}}


    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex align-items-center" data-toggle="modal" data-target="#modal-default">
                            <h3 class="card-title mb-0"><strong>All Categories</strong></h3>
                            <div class="ml-auto">
                                <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary" data-toggle="modal"
                                    data-target="#addStudentClassModal">
                                    <i class="fas fa-plus-circle"></i> Add New Category
                                </a>
                            </div>
                        </div>

                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>SL No</th>
                                        <th>Category Name</th>
                                        {{-- <th>Satatus</th> --}}
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($category as $key => $value)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $value->category_eng }} || {{ $value->category_ban }}</td>
                                            <td>
                                                <!-- Edit Button -->
                                                <a href="{{ route('backend.category.edit',$value->id) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"> Edit</i>
                                                </a>

                                                <!-- Delete Button -->
                                                @if (auth()->user()->role == 'admin')
                                                    <form id="delete-form-{{ $value->id }}"
                                                    action="{{ route('backend.category.delete',$value->id) }}"
                                                    method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                                        onclick="confirmDelete('delete-form-{{ $value->id }}')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                                @endif

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>SL No</th>
                                        <th>Category Name</th>
                                        {{-- <th>Satatus</th> --}}
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>

                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>


    {{-- Model for Class create --}}
    <div class="modal fade" id="modal-default">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">New Category Create</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12">
                        <!-- general form elements -->
                        <div class="card card-primary">
                            <form action="{{ route('backend.category.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label>Category Name (English)</label>
                                    <input type="text" name="category_eng" class="form-control"
                                        placeholder="Enter Category English" value="{{ old('category_eng') }}">
                                    @error('category_eng')
                                        <strong class="text-danger">{{ $message }}</strong>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Category Name (Bangla)</label>
                                    <input type="text" name="category_ban" class="form-control"
                                        placeholder="Enter Category Bangla" value="{{ old('category_ban') }}">
                                    @error('category_ban')
                                        <strong class="text-danger">{{ $message }}</strong>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-outline-primary btn-block">Submit</button>
                            </form>
                        </div>

                        <!-- /.card -->
                    </div>
                </div>
                {{-- <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div> --}}
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    {{-- Delete message --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Delete confirmation with SweetAlert
        function confirmDelete(formId) {
            event.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "This Category Name deleted permanently!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            })
        </script>
    @endif
@endsection


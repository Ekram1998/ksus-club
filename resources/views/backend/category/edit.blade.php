@extends('backend.layouts.app')

@section('content')

 <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Doctors Department</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('backend.category') }}">All Department</a>
                        </li>
                        <li class="breadcrumb-item active">Department Edit</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- left column -->
                <div class="col-md-6">
                    <!-- general form elements -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><strong>Doctor Department Edit</strong></h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form action="{{ route('backend.category.update',$category->id) }}" method="POST">
                            @csrf
                            @method('PUT') <!-- Laravel needs this for update -->

                            <div class="card-body">
                                <div class="form-group">
                                    <label>Category Name (English)</label>
                                    <input type="text" name="category_eng" class="form-control" placeholder="Doctor Department Name"
                                        value="{{ $category->category_eng }}">
                                    @error('category_eng')
                                        <strong class="text-danger">{{ $message }}</strong>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>Category Name (Bangla)</label>
                                    <input type="text" name="category_ban" class="form-control" placeholder="Doctor Department Name"
                                        value="{{ $category->category_ban }}">
                                    @error('category_ban')
                                        <strong class="text-danger">{{ $message }}</strong>
                                    @enderror
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-outline-primary btn-block">Update</button>
                            </div>
                        </form>

                    </div>
                    <!-- /.card -->
                </div>
                <!--/.col (left) -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>

@endsection

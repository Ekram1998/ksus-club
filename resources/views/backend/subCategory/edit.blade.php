@extends('backend.layouts.app')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Setup Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('backend.subcategory') }}">All Sub-Category</a></li>
                        <li class="breadcrumb-item active">Sub-Category Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>


    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">

                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><strong>Edit Seat No</strong></h3>
                        </div>

                        <form action="{{ route('backend.subcategory.update', $subcategory->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="card-body">

                                <div class="row">
                                    <!-- category -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label><strong>Category Name</strong></label>

                                            <select class="form-control" name="category_id">
                                                <option value="">== Select Category ==</option>

                                                @foreach ($category as $value)
                                                    <option value="{{ $value->id }}"
                                                        {{ $subcategory->category_id == $value->id ? 'selected' : '' }}>

                                                        {{ $value->category_ban }} || {{ $value->category_eng }}

                                                    </option>
                                                @endforeach
                                            </select>

                                            @error('category_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- sub category Eng -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label><strong>Sub Category Name (English)</strong></label>
                                            <input type="text" name="subCategory_eng" class="form-control"
                                                placeholder="Sub Category Name English"
                                                value="{{ $subcategory->subCategory_eng }}">
                                            @error('subCategory_eng')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>

                                    <!-- sub category Ban -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label><strong>Sub Category (Bangla)</strong></label>
                                            <input type="text" name="subCategory_ban" class="form-control"
                                                placeholder="Sub Category Name Bangla"
                                                value="{{ $subcategory->subCategory_ban }}">
                                            @error('subCategory_ban')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-outline-primary btn-block">Update</button>
                            </div>

                        </form>

                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection

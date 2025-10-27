@extends('layouts.admin')

@section('title')
Data Petugas
@endsection

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="card w-100 mx-auto">
                <div class="card-header">
                    <h4 class="card-title">Buat Petugas Baru</h4>
                </div>
                <div class="card-body">
                    <div class="basic-form custom_file_input">

                        <form action="{{ route('petugas.store')}} " method="POST" enctype="multipart/form-data" autocomplete="off">
                            @csrf
                            <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <input class="form-control" type="text" placeholder="NIK"
                                            value="{{ old('nik')}}" name="nik">
                                    </div>
                                    <div class="col-sm-6 mt-2 mt-sm-0">
                                        <input class="form-control" type="text" placeholder="John Doe"
                                            value="{{ old('name')}}" name="name">
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <input class="form-control" type="email" placeholder="email@email.com"
                                            value="{{ old('email')}}" name="email">
                                    </div>
                                    <div class="col-sm-4 mt-2 mt-sm-0">
                                        <input class="form-control" type="text" placeholder="0123456789"
                                            value="{{ old('phone')}}" name="phone">
                                    </div>
                                    <div class="col-sm-4 mt-2 mt-sm-0">
                                        <select name="roles">
                                            <option value="ADMIN">Admin</option>
                                            <option value="PETUGAS">Petugas</option>
                                        </select>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <input class="form-control" type="password" placeholder="Password"
                                            value="{{ old('password')}}" name="password">
                                    </div>
                                    <div class="col-sm-6 mt-2 mt-sm-0">
                                        <input class="form-control" type="password" placeholder="Password"
                                            value="{{ old('password')}}" name="password_confirmation">
                                    </div>
                                </div>
<br>
                                <button type="submit" class="btn btn-primary">
                                    Tambah Petugas
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

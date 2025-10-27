@extends('layouts.masyarakat')


@section('title')
Dashboard
@endsection

@section('pageStyle')
<link href="{{asset('assets/vendor/summernote/summernote.css')}}" rel="stylesheet">
<link href="{{asset('assets/vendor/sweetalert2/dist/sweetalert2.min.css')}}" rel="stylesheet">
@endsection

@section('content')

<div class="content-body">
    <div class="container-fluid">
    @if(session()->has('success'))
<div class="alert alert-success alert-dismissible fade show">
<strong>Success!</strong> Laporan Berhasil Dibuat!
</div>
@endif

@if(session()->has('error'))
    <div class="alert alert-danger">
        {{ session()->get('error') }}
    </div>
@endif
        <div class="row">
            <div class="card w-100 mx-auto">
                <div class="card-header">
                    <h4 class="card-title">Buat Laporan</h4>
                </div>
                <div class="card-body">
                    <div class="basic-form custom_file_input">
                        <form action="{{ route('pengaduan.store')}} " method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                            <input type="text" class="form-control input-default " placeholder="Judul" name="title">
                            <br>
                            <textarea class="form-control summernote" rows="15"
                                    placeholder="Silahkan masukkan laporan Anda di sini."
                                    value="{{ old('description')}}" name="description"></textarea>
                            </div>
                            <div class=""></div>
                            <br>
                            <button type="submit" class="btn btn-primary">Laporkan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('pageScript')

<!-- Summernote -->
<script src="{{asset('assets/vendor/summernote/js/summernote.min.js')}}"></script>
<!-- Summernote init -->
<script src="{{asset('assets/js/plugins-init/summernote-init.js')}}"></script>

<script src="{{asset('vendor/sweetalert/sweetalert.all.js')}}"></script>
<!-- <script src="{{asset('assets/js/plugins-init/sweetalert.init.js')}}"></script> -->
@endsection


@extends('layouts.admin')

@section('title')
Data Pengaduan
@endsection

@section('pageStyle')
<link href="{{asset('assets/vendor/datatables/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endsection

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <!-- row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Data Laporan</h4>
                    
      <a href="{{ url('admin/laporan/cetak')}} "
        class="btn btn-primary">
        Export ke PDF
      </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3" class="display min-w850 text-center">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>NIK</th>
                                        <th>Nama</th>
                                        <th>Judul</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                 @forelse ($pengaduan as $item)
                                    <tr>
                                        <td> {{ $item->id }}</td>
                                        <td> {{ $item->user_nik }}</td>
                                        <td> {{ $item->name }}</td>
                                        <td> {{ $item->title }}</td>
                                        <td> {{ $item->created_at }}</td>
                                        <td> {{ $item->status }}</td>
                                      
                                    </tr>
                                    @empty
                                    <tr>
                                        <td>
                                            Data Kosong
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('pageScript')
<script src="{{asset('assets/vendor/datatables/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/js/plugins-init/datatables.init.js')}}"></script>
@endsection

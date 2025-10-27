@extends('layouts.admin')

@section('title')
Data Masyarakat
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
                        <h4 class="card-title">Data Petugas</h4>
                        <a href="{{ route('petugas.create')}} "
        class="btn btn-primary">
        Tambah Petugas
      </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example" class="display min-w850 text-center">
                                <thead>
                                    <tr>
                                        <th>NIK</th>
                                        <th>Nama</th>
                                        <th>No. HP</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                    </tr>
                                </thead>
                                <tbody>
                                     @forelse ($data as $petugas)
                                    <tr>
                                        <td> {{ $petugas->nik }}</td>
                                        <td> {{ $petugas->name }}</td>
                                        <td> {{ $petugas->phone }}</td>
                                        <td> {{ $petugas->email }}</td>
                                        <td> {{ $petugas->roles }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td>
                                            Data Kosong
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                    <th>NIK</th>
                                        <th>Nama</th>
                                        <th>No. HP</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                    </tr>
                                </tfoot>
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

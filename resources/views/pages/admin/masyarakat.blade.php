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
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Data Masyarakat</h4>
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
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($data as $masyarakat)
                                    <tr>
                                        <td> {{ $masyarakat->nik }}</td>
                                        <td> {{ $masyarakat->name }}</td>
                                        <td> {{ $masyarakat->phone }}</td>
                                        <td> {{ $masyarakat->email }}</td>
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

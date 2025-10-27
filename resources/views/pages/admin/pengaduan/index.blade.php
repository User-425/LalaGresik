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
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3" class="display min-w850 text-center">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($items as $item)
                                    <tr>
                                        <td class="text-center"> {{$loop->index + 1}}</td>
                                        <td class="px-4 py-3">
                                        {{ $item->title }}
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            {{ $item->created_at->format('l, d F Y - H:i:s') }}
                                        </td>

                                        <td class="px-4 py-3 text-xs">
                                            {{ $item->status }}
                                        </td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="{{ route('pengaduans.show', $item->id)}} "
                                                    class="btn btn-primary shadow btn-xs sharp mr-1"><i
                                                        class="fa fa-eye"></i></a>
                                                <form action="{{ route('pengaduans.destroy', $item->id)}}"
                                                    method="POST">
                                                    @csrf
                                                    @method('delete') 
                                                        <a href="javascript:void(0);" onclick="event.preventDefault();
                                                      this.closest('form').submit();"
                                                            class="btn btn-danger shadow btn-xs sharp mr-1"><i
                                                                class="flaticon-381-trash-1"></i></a>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-gray-400">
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

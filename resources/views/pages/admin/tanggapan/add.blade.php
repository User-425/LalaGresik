@extends('layouts.admin')

@section('title')
Tanggapan
@endsection

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="card w-100 mx-auto">
                <div class="card-header">
                    <h4 class="card-title">Berikan Tanggapan</h4>
                </div>
                <div class="card-body">
                    <div class="basic-form custom_file_input">
                        <form  action="{{ route('tanggapan.store')}} " method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                            <input type="hidden" name="pengaduan_id" value="{{ $item->id }} ">
                                <br>
                                <textarea class="form-control summernote" rows="15" rows="8" type="text"
                                    placeholder="Isi Tanggapan Anda" value="{{ old('description')}}"
                                    name="tanggapan"></textarea>

                                <br>
                                <select class="form-control" name="status">
                                    <option value="Belum di Proses">Belum di Proses</option>
                                    <option value="Sedang di Proses">Sedang di Proses</option>
                                    <option value="Selesai">Selesai</option>
                                </select>
                            </div>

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

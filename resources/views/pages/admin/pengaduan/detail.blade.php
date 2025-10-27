@extends('layouts.admin')

@section('title')
Detail Pengaduan
@endsection

@section('content')

<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="card w-100 mx-auto">
                <div class="card-header">
                    <h4 class="card-title"> {{ $item->title }}</h4>
                    <div class="flex justify-center my-4">
        <a href="{{ url('admin/pengaduan/cetak', $item->id)}}"
          class="btn btn-primary">
          Export ke PDF
        </a>
        <a href="{{ route('tanggapan.show', $item->id)}}"
          class="btn btn-primary">
          Berikan Tanggapan
        </a>
                </div>  
                </div>
                <div class="card-body">
                    {!! str_replace('src="img', 'src="'.asset('storage').'/img', html_entity_decode($item->description))
                    !!}
                </div>
            </div>
            <div class="card w-100 mx-auto">
                <div class="card-header">
                    <h4 class="card-title"> Tanggapan</h4>
                </div>
                <div class="card-body">
                @if (empty($tangap->tanggapan))
              Belum ada tanggapan
              @else
              {{ $tangap->tanggapan}}
              @endif
                </div>
            </div>
            <div class="card w-100 mx-auto">
                <div class="card-header">
                    <h4 class="card-title">Detail Pengaduan</h4>
                </div>
                <div class="card-body">
                    @foreach($item->details as $ite)
                    <div
                        class="text-gray-800 text-sm font-semibold px-4 py-4 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 dark:text-gray-400 ">

                        <strong>Nama : </strong>
                        <p>{{ $ite->name }}</p>
                        <strong class="mt-4">NIK : </strong>
                        <p>{{ $ite->user_nik }}</p>
                        <strong class="mt-4">No Telepon : </strong>
                        <p>{{ $item->user->phone }}</p>
                        <strong class="mt-4">Tanggal : </strong>
                        <p>{{ $ite->created_at->format('l, d F Y - H:i:s') }}</p>
                        <strong class="mt-4">Status : </strong>
                        @if($item->status =='Belum di Proses')
                        <span
                            class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-md dark:text-red-100 dark:bg-red-700">
                            {{ $item->status }}
                        </span>
                        @elseif ($item->status =='Sedang di Proses')
                        <span
                            class="px-2 py-1 font-semibold leading-tight text-orange-700 bg-orange-100 rounded-md dark:text-white dark:bg-orange-600">
                            {{ $item->status }}
                        </span>
                        @else
                        <span
                            class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-md dark:bg-green-700 dark:text-green-100">
                            {{ $item->status }}
                        </span>
                        @endif
                    </div>

                    <!-- <div class="px-4 py-3 mb-8 flex text-gray-800 bg-white rounded-lg shadow-md dark:bg-gray-800">
                        <div class="relative hidden mr-3  md:block ">
                            <strong class="text-start mb-8 font-semibold">Foto</strong>
                            <img class=" h-32 w-35 " src="{{ Storage::url($item->image) }}" alt="" loading="lazy" />
                        </div>
                        <div class="text-start flex-1 dark:text-gray-400">
                            <strong class="mb-8 font-semibold">Keterangan</strong>
                            <p class="text-gray-800 dark:text-gray-400">
                                {!! html_entity_decode($item->description) !!}
                            </p>
                        </div>
                    </div> -->
                    @endforeach
                    
            </div>

        </div>
    </div>
</div>
@endsection
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan</title>
  <style>
    
  </style>
</head>
<body>
  <div class="container">
    <div class="title mb-5" style="text-align: center;">
      <h2>Layanan Laporan Gresik</h2>
    </div>

    <div class="card w-100 mx-auto">
        <div class="card-header">
            <div class="row">
                <div class="col">
                    <h4>{{ $pengaduan->title }}</h4>
                    <p>{{ $pengaduan->created_at->format('l, d F Y') }}</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            <strong> Nama : </strong>
            <p> {{ $pengaduan->name }}</p>
            <strong> NIK : </strong>
            <p> {{ $pengaduan->user_nik }}</p>
            <strong> No. Telepon : </strong>
            <p> {{ $pengaduan->user->phone }}</p>
            <strong> Status : </strong>
            <p>{{ $pengaduan->status }}</p>
        </div>
    </div>
    
  <div class="card w-100 mx-auto">
        <div class="card-body">
        <h2 style="text-align: center;">{{ $pengaduan->title }}</h2>
        <br>
            {!! str_replace('http://127.0.0.1:8000/', '/', html_entity_decode($pengaduan->description))
            !!}
        </div>
    </div>
  </div>
</body>
</html>
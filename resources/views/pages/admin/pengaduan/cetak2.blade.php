<!DOCTYPE html>
<html lang="en" style="text-align: center;">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan</title>
  <style>
    table {
    border-collapse: collapse;
    margin: 25px 0;
    font-size: 0.9em;
    font-family: sans-serif;
    min-width: 400px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
    text-align: center;
    width: 100%;
    margin-bottom: 1rem;
    color: #000;
    vertical-align: top;
    border-color: #dee2e6
}
th{
    background-color: #3089ef;
    color: #ffffff;
    text-align: center;
}


  </style>
</head>
<body>
<div class="content-body">
    <div class="container-fluid">
        <!-- row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Data Laporan</h2>
                        <h4>{{date('Y-m-d H:i:s');}}</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($items as $item)
                                    <tr>
                                        <td> {{$loop->index + 1}}</td>
                                        <td>
                                        {{ $item->title }}
                                        </td>
                                        <td >
                                            {{ $item->created_at->format('l, d F Y - H:i:s') }}
                                        </td>

                                        <td>
                                            {{ $item->status }}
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
                        <div style="text-align: left;">
                        <strong>Belum di Proses  : {{$pending}}</strong><br>
                        <strong>Sedang di Proses : {{$process}}</strong><br>
                        <strong>Selesai : {{$success}}</strong><br>
                        <strong>Total : {{$pengaduan}}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

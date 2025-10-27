<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lala Gresik</title>

    <link href="{{asset('assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/css/admin.css')}}" rel="stylesheet">
    <!-- <style>
body{
  background-color: white !important;
}
</style> -->
</head>

<body>
    <div class="container mt-5 ">
        <div class="title text-center mb-5">
            <h2>Layanan Laporan Online Gresik</h2>
        </div>

    </div>
    <div class="card w-100 mx-auto">
        <div class="card-header">
            <h4 class="card-title">Data Laporan</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-responsive-md">
                    <thead class="thead text-center">
                        <tr>
                            <th class="width80" scope="col"><strong>ID</strong></th>
                            <th scope="col"><strong>NIK</strong></th>
                            <th scope="col"><strong>Nama</strong></th>
                            <th scope="col"><strong>Judul</strong></th>
                            <th scope="col"><strong>Tanggal</strong></th>
                            <th scope="col"><strong>Status</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengaduan as $item)

                        <tr>
                            <td>{{ $item->id }} </td>
                            <td>{{ $item->user_nik }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->title }}</td>
                            <td>{{ $item->created_at->format('l, d F Y') }}</td>
                            <td>{{ $item->status }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>

</html>

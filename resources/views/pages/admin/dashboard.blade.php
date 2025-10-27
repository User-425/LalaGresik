@extends('layouts.admin')


@section('title')
Dashboard
@endsection

@section('pageStyle')
 <!-- Chartist -->
 <link rel="stylesheet" href="{{asset('assets/vendor/chartist/css/chartist.min.css')}}">
@endsection

@section('content')
<div class="content-body">
            <div class="container-fluid">
            <div class="col-xl-12 col-lg-12 col-sm-12">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-sm-6 mx-auto">
                                <div class="widget-stat card bg-dark">
                                    <div class="card-header border-0 pb-0">
                                        <h3 class="card-title text-white">Total Laporan</h3>
                                        <h5 class="text-white mb-0">{{ $pengaduan }}</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <div class="ico-sparkline">
                                            <div id="sparkline12" data-values="{{json_encode([$pending,$process,$success])}}"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <!-- row -->
                <div class="row">
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="widget-stat card bg-info">
                            <div class="card-body  p-4">
                                <div class="media">
                                    <span class="mr-3">
                                        <i class="flaticon-381-folder-6"></i>
                                    </span>
                                    <div class="media-body text-white text-right">
                                        <p class="mb-1">Jumlah Pengaduan</p>
                                        <h3 class="text-white"> {{ $pengaduan }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="widget-stat card bg-danger">
                            <div class="card-body p-4">
                                <div class="media">
                                    <span class="mr-3">
                                        <i class="flaticon-381-blueprint"></i>
                                    </span>
                                    <div class="media-body text-white text-right">
                                        <p class="mb-1">Belum di Proses</p>
                                        <h3 class="text-white">{{ $pending }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="widget-stat card bg-success">
                            <div class="card-body p-4">
                                <div class="media">
                                    <span class="mr-3">
                                        <i class="flaticon-381-map-2"></i>
                                    </span>
                                    <div class="media-body text-white text-right">
                                        <p class="mb-1">Sedang di Proses</p>
                                        <h3 class="text-white"> {{ $process }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="widget-stat card bg-primary">
                            <div class="card-body p-4">
                                <div class="media">
                                    <span class="mr-3">
                                        <i class="flaticon-381-success"></i>
                                    </span>
                                    <div class="media-body text-white text-right">
                                        <p class="mb-1">Selesai</p>
                                        <h3 class="text-white"> {{ $success }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if( Auth::user()->roles == 'ADMIN')
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="widget-stat card bg-secondary">
                            <div class="card-body  p-4">
                                <div class="media">
                                    <span class="mr-3">
                                        <i class="flaticon-381-user-3"></i>
                                    </span>
                                    <div class="media-body text-white text-right">
                                        <p class="mb-1">Jumlah User</p>
                                        <h3 class="text-white"> {{ $user }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="widget-stat card bg-warning">
                            <div class="card-body p-4">
                                <div class="media">
                                    <span class="mr-3">
                                        <i class="flaticon-381-user-1"></i>
                                    </span>
                                    <div class="media-body text-white text-right">
                                        <p class="mb-1">Jumlah Petugas</p>
                                        <h3 class="text-white"> {{ $petugas }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="widget-stat card bg-custom">
                            <div class="card-body p-4">
                                <div class="media">
                                    <span class="mr-3">
                                        <i class="flaticon-381-user-2"></i>
                                    </span>
                                    <div class="media-body text-white text-right">
                                        <p class="mb-1">Jumlah Admin</p>
                                        <h3 class="text-white"> {{ $admin }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="widget-stat card bg-dark">
                            <div class="card-body p-4">
                                <div class="media">
                                    <span class="mr-3">
                                        <i class="flaticon-381-smartphone"></i>
                                    </span>
                                    <div class="media-body text-white text-right">
                                        <p class="mb-1">Jumlah Tanggapan</p>
                                        <h3 class="text-white">  {{ $tanggapan }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
@endsection


@section('pageScript')
    <!-- Chartist -->
    <script src="{{asset('assets/vendor/chartist/js/chartist.min.js')}}"></script>
    <script src="{{asset('assets/vendor/chartist-plugin-tooltips/js/chartist-plugin-tooltip.min.js')}}"></script>

    <!-- Flot -->
    <script src="{{asset('assets/vendor/flot/jquery.flot.js')}}"></script>
    <script src="{{asset('assets/vendor/flot/jquery.flot.pie.js')}}"></script>
    <script src="{{asset('assets/vendor/flot/jquery.flot.resize.js')}}"></script>
    <script src="{{asset('assets/vendor/flot-spline/jquery.flot.spline.min.js')}}"></script>

    <!-- Chart sparkline plugin files -->
    <script src="{{asset('assets/vendor/jquery-sparkline/jquery.sparkline.min.js')}}"></script>
    <script src="{{asset('assets/js/plugins-init/sparkline-init.js')}}"></script>

    <!-- Chart piety plugin files -->
    <script src="{{asset('assets/vendor/peity/jquery.peity.min.js')}}"></script>
    <script src="{{asset('assets/js/plugins-init/piety-init.js')}}"></script>
    <script src="{{asset('assets/vendor/chart.js/Chart.bundle.min.js')}}"></script>

    <!-- Init file -->
    <script src="{{asset('assets/js/plugins-init/widgets-script-init.js')}}"></script>
<script>
var sparkLine12 = function(){
		if(jQuery('#sparkline12').length > 0 ){
			//Pie
			$("#sparkline12").sparkline([{{ $pending }}, {{ $process }}, {{ $success }}], {
				type: "pie",
				height: "100",
				resize: !0,
				sliceColors: ["rgba(253, 115, 115, 0.8)", "rgba(245, 226, 39, 0.8)", "rgba(62, 245, 39, 0.8)"]
			});
		}	
	}

</script>

@endsection

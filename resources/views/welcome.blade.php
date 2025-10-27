<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Lala Gresik - Layanan Laporan Gresik</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="{{asset('assets/img/Lala.png')}}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@600;700&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="{{asset('assets/css/vendor/font-awesome.css')}}" rel="stylesheet">
    <link href="{{asset('assets/css/vendor/bootstrap-icons.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <!-- Libraries Stylesheet -->
    <link href="{{asset('assets/lib/animate/animate.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{asset('assets/css/main.css')}}" rel="stylesheet">
    <link href="{{asset('assets/css/style.css')}}" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top px-4 px-lg-5">
        <a href="index.html" class="navbar-brand d-flex align-items-center">
            <h1 class="m-0"><img class="img-fluid" src="{{asset('assets/img/Lala_full.png')}}" alt="icon"></h1>
        </a>
        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav mx-auto bg-light rounded pe-4 py-3 py-lg-0">
                <a href="#hero" class="nav-item nav-link active">Beranda</a>
                <a href="#cara" class="nav-item nav-link">Cara Melaporkan</a>
                <a href="#tentang" class="nav-item nav-link">Tentang Kami</a>
            </div>
        </div>
        <a href="{{ url('login') }}" class="btn btn-primary px-4 d-none d-lg-block">Login</a>
    </nav>
    <!-- Navbar End -->


    <!-- Header Start -->
    <section id="hero" class="hero">
    <div class="container position-relative">
      <div class="row gy-5" data-aos="fade-in">
        <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center text-center text-lg-start">
          <h2>Welcome to <span>Layanan Laporan Gresik</span></h2>
          <p>Laporkan Masalahmu, Dukung Kota Gresik yang Lebih Maju dan Sejahtera dengan Aplikasi Layanan Laporan</p>
          <div class="d-flex justify-content-center justify-content-lg-start">
            <a href="#about" class="btn-get-started">Laporkan</a>
            <a href="https://www.youtube.com/watch?v=YkDnAMeuLIw" class="glightbox btn-watch-video d-flex align-items-center"><i class="bi bi-play-circle"></i><span>Watch Video</span></a>
          </div>
        </div>
        <div class="col-lg-6 order-1 order-lg-2">
          <img src="{{asset('assets/img/gresik.png')}}" class="img-fluid" alt="" data-aos="zoom-out" data-aos-delay="100">
        </div>
      </div>
    </div>

    <div class="icon-boxes position-relative">
      <div class="container position-relative">
        <div class="row gy-4 mt-5">

          <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="icon-box">
              <div class="icon"><i class="bi bi-lightning"></i></div>
              <h4 class="title"><a href="javascript:void(0)" class="stretched-link">Cepat</a></h4>
            </div>
          </div>
          <!--End Icon Box -->

          <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="icon-box">
              <div class="icon"><i class="bi bi-bullseye"></i></div>
              <h4 class="title"><a href="javascript:void(0)" class="stretched-link">Tepat</a></h4>
            </div>
          </div>
          <!--End Icon Box -->

          <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="icon-box">
              <div class="icon"><i class="bi bi-clipboard-check"></i></div>
              <h4 class="title"><a href="javascript:void(0)" class="stretched-link">Solutif</a></h4>
            </div>
          </div>
          <!--End Icon Box -->

          <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="icon-box">
              <div class="icon"><i class="bi bi-hand-thumbs-up"></i></div>
              <h4 class="title" id="cara"><a href="javascript:void(0)" class="stretched-link">Mudah</a></h4>
            </div>
          </div>
          <!--End Icon Box -->

        </div>
      </div>
    </div>

    </div>
  </section>
    <!-- Header End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="position-relative overflow-hidden rounded ps-5 pt-5 h-100" style="min-height: 400px;">
                        <img class="position-absolute w-100 h-100" src="{{asset('assets/img/about.jpg')}}" alt="" style="object-fit: cover;">
                        <div class="position-absolute top-0 start-0 bg-white rounded pe-3 pb-3" style="width: 200px; height: 200px;">
                            <div class="d-flex flex-column justify-content-center text-center bg-primary rounded h-100 p-3">
                                <h1 class="text-white mb-0">23</h1>
                                <h2 class="text-white">Tahun</h2>
                                <h5 class="text-white mb-0">Pengalaman</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="h-100 text-center">
                        <h1 class="display-6 mb-5">Kemudahan Membuat Laporan</h1>
                        <p class="fs-5 text-primary mb-4">Rasakan Kemudahan Membuat Laporan Hanya dalam Empat Langkah</p>
                        
	<div class="row">
		<div class="col-md-3">
		<div class="card text-center">
  <div class="card-body">
    <h5 class="card-title">Laporkan</h5>
    <h1><i class="bi bi-pencil-square"></i></h1>
    <p class="card-text">Tulis Laporan Anda dengan Detail dan Jelas</p>
  </div>
</div>
		</div>
		<div class="col-md-3">
		<div class="card text-center">
  <div class="card-body">
    <h5 class="card-title">Verifikasi</h5>
    <h1><i class="bi bi-clipboard-check"></i></h1>
    <p class="card-text">Tunggu Hingga Laporan Anda Selesai diverifikasi</p>
  </div>
  </div>
</div>
		<div class="col-md-3">
    <div class="card text-center">
  <div class="card-body">
    <h5 class="card-title">Penanganan</h5>
    <h1><i class="bi bi-tools"></i></h1>
    <p class="card-text">Laporan Anda Sedang dalam Penanganan</p>
  </div>
  </div>
		</div>
		<div class="col-md-3">
		<div class="card text-center">
  <div class="card-body">
    <h5 class="card-title">Selesai</h5>
    <h1><i class="bi bi-check2-square"></i></h1>
    <p class="card-text">Nikmati Kota Gresik yang Lebih Baik</p>
  </div>
  </div>
		</div>
	</div>
                
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Facts Start -->
    <div class="container-fluid overflow-hidden my-5 px-lg-0" id="tentang">
      <div class="container facts px-lg-0">
        <div class="row g-0 mx-lg-0">
          <div class="col-lg-6 facts-text wow fadeIn" data-wow-delay="0.1s">
            <div class="h-100 px-4 ps-lg-0">
              <h1 class="text-white mb-4">Profesionalisme yang Pertama</h1>
              <p class="text-light mb-5">
                Layanan Laporan Gresik berkomitmen dengan standar yang tinggi dalam hal etika, kualitas, dan kinerja profesional. Kami menginginkan hasil terbaik agar Gresik bisa menjadi lebih maju dan sejahtera.
              </p>
            </div>
          </div>
          <div class="col-lg-6 facts-counter wow fadeIn" data-wow-delay="0.5s">
            <div class="h-100 px-4 pe-lg-0 text-center">
              <div class="row g-5 justify-content-between">
                <div class="col">
                  <h1 class="display-5" data-toggle="counter-up">{{$pengaduan}}</h1>
                  <p class="fs-5 text-primary">Laporan Diterima</p>
                </div>
                <div class="container">
                <div class="row">
                <div class="col">
                  <h1 class="display-5" data-toggle="counter-up">{{$success}}</h1>
                  <p class="fs-5 text-primary">Selesai</p>
                </div>
                <div class="col">
                  <h1 class="display-5" data-toggle="counter-up">{{$process}}</h1>
                  <p class="fs-5 text-primary">Proses</p>
                </div>
                <div class="col">
                  <h1 class="display-5" data-toggle="counter-up">{{$pending}}</h1>
                  <p class="fs-5 text-primary">Belum</p>
                </div>
                </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Facts End -->

    <!-- Testimonial Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto" style="max-width: 500px;">
                <h1 class="display-6 mb-5">Kata Mereka</h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-3 d-none d-lg-block">
                    <div class="testimonial-left h-100">
                        <img class="img-fluid animated pulse infinite" src="{{asset('assets/img/testimonial-1.jpg')}}" alt="">
                        <img class="img-fluid animated pulse infinite" src="{{asset('assets/img/testimonial-2.jpg')}}" alt="">
                        <img class="img-fluid animated pulse infinite" src="{{asset('assets/img/testimonial-3.jpg')}}" alt="">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <div class="owl-carousel testimonial-carousel">
                        <div class="testimonial-item text-center">
                            <img class="img-fluid rounded mx-auto mb-4" src="{{asset('assets/img/testimonial-1.jpg')}}" alt="">
                            <p class="fs-5">Laporan pengaduan sangat bermanfaat dan membantu peningkatan kualitas pelayanan publik di Gresik.</p>
                            <h5>Dewi Kartika</h5>
                            <span>Penulis</span>
                        </div>
                        <div class="testimonial-item text-center">
                            <img class="img-fluid rounded mx-auto mb-4" src="{{asset('assets/img/testimonial-2.jpg')}}" alt="">
                            <p class="fs-5">Laporan pengaduan diterima dan ditangani dengan cepat dan tepat sasaran.</p>
                            <h5>Rama Wirawan</h5>
                            <span>Wiraswasta</span>
                        </div>
                        <div class="testimonial-item text-center">
                            <img class="img-fluid rounded mx-auto mb-4" src="{{asset('assets/img/testimonial-3.jpg')}}" alt="">
                            <p class="fs-5">Layanan Laporan Gresik sangat cepat dan efisien.</p>
                            <h5>Arya Samudra</h5>
                            <span>Jurnalis</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 d-none d-lg-block">
                    <div class="testimonial-right h-100">
                        <img class="img-fluid animated pulse infinite" src="{{asset('assets/img/testimonial-1.jpg')}}" alt="">
                        <img class="img-fluid animated pulse infinite" src="{{asset('assets/img/testimonial-2.jpg')}}" alt="">
                        <img class="img-fluid animated pulse infinite" src="{{asset('assets/img/testimonial-3.jpg')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-4">
                <h1 class="m-0"><img class="img-fluid" style="width: 50%;" src="{{asset('assets/img/Lala_full.png')}}" alt=""></h1>
                    <p>Layanan Laporan Gresik adalah sebuah aplikasi yang memungkinkan masyarakat di kota Gresik untuk melaporkan berbagai macam permasalahan yang terjadi di lingkungan mereka secara cepat secara online.</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-square me-1" href="https://twitter.com/pemkab_gresik"><i class="bi bi-twitter"></i></a>
                        <a class="btn btn-square me-1" href="https://www.facebook.com/pemkabgresik/?locale=id_ID"><i class="bi bi-facebook"></i></a>
                        <a class="btn btn-square me-1" href="https://youtube.com/c/PemkabGresikChannel"><i class="bi bi-youtube"></i></a>
                        <a class="btn btn-square me-1" href="https://www.instagram.com/pemkabgresik/"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2"></div>
                <div class="col-lg-6 col-md-6">
                    <h5 class="text-light mb-4">Alamat</h5>
                    <p><i class="bi bi-map me-3"></i>Jl. Dr. Wahidin Sudirohusodo No. 60 Gresik</p>
                    <p><i class="bi bi-phone me-3"></i>(031) 39928780</p>
                </div>
            </div>
        </div>
        <div class="container-fluid copyright">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a href="#">LaLa Gresik</a>, All Right Reserved.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="{{asset('assets/js/vendor/Jquery.js')}}"></script>
    <script src="{{asset('assets/js/vendor/bootstrap-bundle.js')}}"></script>
    <script src="{{asset('assets/lib/wow/wow.min.js')}}"></script>
    <script src="{{asset('assets/lib/easing/easing.min.js')}}"></script>
    <script src="{{asset('assets/lib/waypoints/waypoints.min.js')}}"></script>
    <script src="{{asset('assets/lib/owlcarousel/owl.carousel.min.js')}}"></script>
    <script src="{{asset('assets/lib/counterup/counterup.min.js')}}"></script>

    <!-- Template Javascript -->
    <script src="{{asset('assets/js/main.js')}}"></script>
</body>

</html>
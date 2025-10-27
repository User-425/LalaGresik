<!DOCTYPE html>
<html lang="en" class="">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Register - Lala Gresik</title>
    <link rel="icon" type="image/png" sizes="16x16" href="./images/favicon.png">
    <link href="{{asset('assets/css/admin.css')}}" rel="stylesheet">
    <link href="{{asset('assets/css/custom.css')}}" rel="stylesheet">
</head>

<body class=" customized-bg1">
    <div class="authincation ">
        <div class="container ">
            <div class="row justify-content-center  align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <h4 class="text-center mb-4">Buat Akun</h4>
                                    <form action="{{ route('register') }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <label class="mb-1"><strong>NIK</strong></label>
                                            <input type="text" name="nik" value="{{ old('nik') }}"
                                                class="form-control @error('nik') is-invalid @enderror" id="nik"
                                                required>
                                            @error('nik')
                                            <div class="invalid-feedback">Silahkan masukkan NIK Anda!</div>
                                            {{$message}}
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label class="mb-1"><strong>Nama Lengkap</strong></label>
                                            <input type="text" name="name" value="{{ old('name') }}"
                                                class="form-control @error('name') is-invalid @enderror" id="name"
                                                required>
                                            @error('name')
                                            <div class="invalid-feedback">Silahkan masukkan Nama Lengkap Anda!</div>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label class="mb-1"><strong>Nomor Telp</strong></label>
                                            <input type="text" name="phone" value="{{ old('phone') }}"
                                                class="form-control @error('phone') is-invalid @enderror" id="phone"
                                                required>
                                            @error('telp')
                                            <div class="invalid-feedback">Silahkan masukkan nomor telepon anda!</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label class="mb-1"><strong>Email</strong></label>
                                            <input type="email" name="email" value="{{ old('email') }}"
                                                class="form-control @error('email') @enderror" id="yourEmail" required>
                                            @error('email')
                                            <div class="invalid-feedback">Silahkan masukkan Email Anda!</div>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label class="mb-1"><strong>Password</strong></label>
                                            <input type="password" name="password" value="{{ old('password') }}"
                                                class="form-control @error('password') is-invalid @enderror"
                                                id="yourPassword" required>
                                            @error('pasword')
                                            <div class="invalid-feedback">Silahkan masukkan password Anda!</div>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label class="mb-1"><strong>Konfirmasi Password</strong></label>
                                            <input type="password" name="password_confirmation" class="form-control"
                                                id="yourPassword" required>
                                        </div>
                                        <div class="text-center mt-4">
                                            <button type="submit" class="btn btn-primary btn-block">Buat Akun</button>
                                        </div>
                                    </form>
                                    <div class="new-account mt-3">
                                        <p>Sudah memiliki akun? <a class="text-primary" href="{{ route('login') }}">Masuk</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--**********************************
	Scripts
***********************************-->
    <!-- Required vendors -->
    <script src="./vendor/global/global.min.js"></script>
    <script src="./vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="./js/custom.min.js"></script>
    <script src="./js/deznav-init.js"></script>

</body>

</html>

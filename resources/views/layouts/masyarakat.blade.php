<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title') - Lala Gresik</title>

 @include('includes.masyarakat.style')
 @yield('pageStyle')
</head>

<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->


    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        @include('includes.masyarakat.navbar')

        @include('includes.masyarakat.header')

        @include('includes.masyarakat.sidebar')

        @yield('content')

        @include('includes.masyarakat.footer')

            </div>

        @include('includes.masyarakat.script')
        @yield('pageScript')
</body>

</html>

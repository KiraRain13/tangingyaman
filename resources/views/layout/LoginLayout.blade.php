<!DOCTYPE html>

<html>

<head>
    <meta name="viewport" content="width=device-width" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- css -->
    <link rel="stylesheet" href="{{ URL::asset('css/login.css'); }}" type="text/css">

    <title>@yield('title') | Bayanihan Portal</title>
</head>

<body>
    <div class="background-overlay"></div>

    <div class="row min-vh-100 align-items-center">
        <div class="col-sm-1 col-md-2  col-lg-3 p-0"></div>
        <div class="col-sm-10 col-md-8  col-lg-6 p-0 text-center">
            @yield('content')
        </div>
        <div class="col-sm-1 col-md-2 col-lg-3 p-0"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            var randomImage = Math.floor(Math.random() * 3) + 1;
            var imageUrl = "{{ URL::to('/') }}/images/login-pic" + randomImage + ".jpg";

            $('body').css('background-image', "url('" + imageUrl + "')");
        });
    </script>

</body>

</html>
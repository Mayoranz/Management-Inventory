<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ env('APP_NAME') }}</title>

    <link rel="stylesheet" href="{{ asset('template') }}/assets/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
        }
    </style>
</head>
<body>

<div class="min-vh-100 d-flex align-items-center justify-content-center">
    @yield('content')
</div>

</body>
</html>
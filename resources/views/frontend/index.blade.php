<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pixels - PrebuiltUI</title>
    <link rel="stylesheet" href="{{ asset('css/output.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/favicon.ico') }}">
</head>

<body>
    @include('frontend.header')

    @yield('content')

    @include('frontend.footer')
    <script src="{{ asset('js/front.js') }}"></script>
</body>

</html>

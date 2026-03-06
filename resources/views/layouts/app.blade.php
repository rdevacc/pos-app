<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'POS App')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('css')

</head>

<body class="bg-gray-100">

@include('partials.sidebar')

@include('partials.navbar')


<main id="main-content" class="ml-60 bg-blue-300/20 pt-20 p-6 transition-all duration-300">

    <div class="max-w-8xl mx-auto">

        @yield('content')

    </div>

</main>


@yield('scripts')

</body>
</html>
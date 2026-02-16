<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
   
</head>
<body>

    @include('components.organisms.navbar')

    <main class="container">
        @yield('content')
    </main>

</body>
</html>

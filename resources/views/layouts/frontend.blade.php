<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- <link rel="stylesheet" href="{{ asset('css/frontend.css') }}"> --}}

    <title>Document</title>
    @vite(['resources/css/app.css','resources/scss/app.scss', 'resources/js/app.js']) 
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    {{-- <script src="https://unpkg.com/lucide@latest"></script> --}}
</head>

<body>
    {{-- <x-frontend.navigation /> --}}
    <main>
        @yield('content')
    </main>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>

</html>

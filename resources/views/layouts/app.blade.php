<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Project Manager')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>


<main class="w-md mx-auto px-4 py-8">
    @if(session('success'))
        <div class="w-full max-w-md px-8 py-4 mb-6 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="w-full max-w-md px-8 py-4 mb-6 bg-green-100 border border-red-400 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</main>

</body>
</html>
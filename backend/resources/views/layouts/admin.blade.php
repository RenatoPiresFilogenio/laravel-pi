<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])


    <link rel="stylesheet" href="style.css">
    <title>fodase.com</title>
</head>

<body>
    <header class="header">
        <div class="content-header">
            <h2 class="title-logo">
                <a href="{{ route('dashboard') }}">principal</a>
            </h2>
            <ul class="lista-nav-link">
                <li><a href="#" class="nav-link">Usuários</a></li>
                <li><a href="{{ route('dashboard') }}" class="nav-link">Sair</a></li>
            </ul>
        </div>
    </header>
    @yield('content')

</body>

</html>

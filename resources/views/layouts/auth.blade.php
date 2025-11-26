<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Portal Corporativo')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite('resources/css/loginStyle.css')
</head>
<body>
    <div class="login-container">
        <div class="login-brand-section2">
            <img class="brand-logo" src="{{ asset('img/LOGORIB_BLANCO.png') }}" alt="Logo RIB Logísticas">
        </div>

        <div class="login-form-section">
            @yield('content')
        </div>
        
    </div>
</body>
</html>

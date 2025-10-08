<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>

    <!-- Fonts -->

    <!-- Styles -->
    <link rel="stylesheet" href="css/welcome.css">
</head>
<body>
    <div class="container">
        <div class="content">
            <div class="image-section">
                <img src="images/welcomepay.png" alt="Payroll Illustration">
            </div>
            <div class="text-section">
                <h1>EasyPayroll</h1>
                <p>Welcome to the PT Karsasoft Bara Technology payroll application. Specialization: Web 3, Blockchain, Smart Contract, Front End Developer, Back End Developer, Web and mobile application, IT Audit</p>
                <div class="buttons">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="button register">Register</a>
                    @endif
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="button login">Login</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>

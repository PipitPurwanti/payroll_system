<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <link rel="stylesheet" href="./css/register.css">
</head>
<body>
    <div class="background-register">
        <img src="images/welcomepay.png" alt="Background Register" class="background-register">
    </div>

    @if(Session::has('alert'))
    <div class="alert alert-danger">{{ Session::get('alert') }}</div>
    @endif

    @if(Session::has('alert-success'))
    <div class="alert alert-success">{{ Session::get('alert-success') }}</div>
    @endif

    <div class="register-container">
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="container">
                <h1>Register</h1>
                <hr>
                
                <input type="text" class="input-field" placeholder="Name" name="name" id="name" required>

                <input type="email" class="input-field" placeholder="Email" name="email" id="email" required>

                <input type="password" class="input-field" placeholder="Password" name="password" id="password" required>

                <input type="password" class="input-field" placeholder="Repeat Password" name="password_confirmation" id="password_confirmation" required>
                <hr>

                <button type="submit" class="registerbtn">Register</button>
            </div>

            <div class="container signin">
                <p>Already have an account? <a href="#">Sign in</a>.</p>
            </div>
        </form>
    </div>
</body>
</html>

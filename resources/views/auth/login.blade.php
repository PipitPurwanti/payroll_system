<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="./css/login.css" rel="stylesheet" />

    </head>
    <body>
      <div class="background-login">
        <img src="images/welcomepay.png" alt="Background Login" class="background-login">
      </div>
    
    <div class="login-container">
      <form method="POST" action="{{ route('login') }}">
          @csrf
          <div class="container">
              <h1>Login</h1>
                        
              <label for="email"><b>Email</b></label>
              <input type="text" class="input-field" placeholder="Enter Email" name="email" id="email" required>
          
              <label for="psw"><b>Password</b></label>
              <input type="password" class="input-field" placeholder="Enter Password" name="password" id="password" required>
                                 
              <button type="submit" class="loginbtn">Login</button>
            </div>  
          </form>
        </div>
    </body>
</html>

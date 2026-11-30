<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/all.min.css')}}">
    <link rel="icon" type="image/png" href="{{asset('assets/frontend/images/logo.png')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/authentification.css')}}">
    <title>Authentification | Trainer</title>
</head>

<body>

    <div class="container" id="container">
        <div class="form-container sign-up">
            
            <form method="POST" action="{{ route('trainer.register') }}">
                @csrf
                <input type="text" placeholder="First name" name="nom" id="nom" required>
                <input type="text" placeholder="Last name" name="prenom" id="prenom" required>
                <input type="text" placeholder="Spécialité" name="specialité" id="specialité" required>
                <input type="email" placeholder="Email" name="email" id="email" required>
                <input type="text" placeholder="Username" name="username" id="username" required>
                <input type="password" placeholder="Password" name="motdepasse" id="motdepasse" required>
                <button type="submit">Sign Up</button>
            </form>
        </div>
        <div class="form-container sign-in">
            
            <form method="POST" action="{{ route('trainer.login') }}">
                @csrf
                <input type="text" placeholder="Username" name="username" id="username" required>
                <input type="password" placeholder="Password" id="motdepasse" name="motdepasse" required>
                <a href="#">Forget Your Password?</a>
                <button type="submit">Sign In</button>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Welcome Back!</h1>
                    <p>Enter your personal details to use all of site features</p>
                    <button class="hidden" id="login">Sign In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello, Trainer!</h1>
                    <p>Register with your personal details to use all of site features</p>
                    <button class="hidden" id="register">Sign Up</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{asset('assets/frontend/js/authentification.js')}}"></script>
</body>

</html>
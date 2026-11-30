<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/all.min.css')}}">
    <link rel="icon" type="image/png" href="{{asset('assets/frontend/images/logo.png')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/authentification.css')}}">
    <title>Authentification | Training Manager</title>
</head>

<body>

    <div class="container" id="container">
        <div class="form-container sign-in">
            <form>
                <h1>Reset your password</h1>
                <br>
                <span></span>
                <input type="email" placeholder="email">
                <button><a href="#">Reset Password</a></button>
                <button><a href="authentificationF.html">Return to Login</a></button>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-right">
                    <h1>Forget Your Password?</h1>
                    <p>We will email you instructions to reset the password.</p>
                </div> 
            </div>
        </div>
    </div>

    <script src="{{asset('assets/frontend/js/authentification.js')}}"></script>
</body>

</html>
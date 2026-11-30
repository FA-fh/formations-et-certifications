<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/all.min.css')}}">
    <link rel="icon" type="image/png" href="{{asset('assets/frontend/images/logo.png')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/authentification.css')}}">
    <title>Authentication</title>
</head>

<body>

    <div class="container" id="container">
        <div class="form-container sign-up">
            <form>
                <h1>I'm Participant</h1>
                <br>
                <button><a href="/authenticationP">Click here</a></button>
            </form>
        </div>
        <div class="form-container sign-in">
            <form>
                <h1>I'm Trainer</h1>
                <br>
                <button><a href="/authenticationF">Click here</a></button>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Are you a trainer ?</h1>
                    <p>Click the button below to authenticate as a trainer and access site features.</p>
                    <button class="hidden" id="login">Trainer</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Are you a participant ?</h1>
                    <p>Click the button below to authenticate as a participant and access site features.</p>
                    <button class="hidden" id="register">Participant</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{asset('assets/frontend/js/authentification.js')}}"></script>
</body>

</html>
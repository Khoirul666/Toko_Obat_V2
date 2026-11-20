<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{asset('login_form')}}/style.css">
</head>

<body>

    <div class="login-container">

        <!-- Bagian ilustrasi -->
        <div class="login-image">
            <img src="Two_factor_authentication.jpeg"
                alt="Two Factor Authentication">
        </div>

        <!-- Bagian form login -->
        <div class="login-content">

            <div class="login-form">

                <h2>ALDAN JAYA</h2>

                <form method="POST" action="{{ route('login') }}">
                    {{ csrf_field() }}
                    <div class="input-group">
                        <span>👤</span>
                        <input type="text"
                            name="username"
                            placeholder="Username"
                            required>
                    </div>
                    @if ($errors->has('username'))
                    <div>
                        {{ $errors->first('username') }}
                    </div>
                    @endif
                    <br>
                    <div class="input-group">
                        <span>🔒</span>
                        <input type="password"
                            name="password"
                            placeholder="Password"
                            required>
                    </div>
                    @if ($errors->has('password'))
                    <div>
                        {{ $errors->first('password') }}
                    </div>
                    @endif
                    <br>

                    <button type="submit">LOGIN</button>

                </form>

            </div>
        </div>

    </div>

</body>

</html>
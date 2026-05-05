<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BSSR PROGRESS REPORT</title>
  <link rel="stylesheet" href="{{ asset('/login2/style.css') }}">
  <style>
    body::before {
      content: "";
      position: absolute;
      width: 100%;
      height: 100%;
      background: url('{{ asset('login2/img/pxfuel.jpg') }}') no-repeat center center;
      background-size: cover;
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="col-md-6 text-center mb-5">
        <img src="{{ asset('login20/images/bssr1_hd.png') }}" alt="Heading Image" class="img-fluid" style="max-width: 50%; height: auto;">
      </div>
      <br>
      <div class="input-field">
        <input id="email" type="text" class="@error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
        <label for="email">username</label>
      </div>
      
      <div class="input-field">
        <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
        <label for="password">password</label>
        @error('password')
          <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
          </span>
        @enderror
      </div>
      @if ($errors->has('email'))
        <div class="alert alert-danger">
          <strong>{{ $errors->first('email') }}</strong>
        </div>
      @endif
      
      <div class="forget">
        <label for="remember">
          
          <p></p>
        </label>
        <a href="#">Forgot password?</a>
      </div>      
      <button type="submit">Log In</button>
      
      <div class="register">
        <p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
      </div>
    </form>
  </div>
</body>
</html>

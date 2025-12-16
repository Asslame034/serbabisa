<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Serba Bisa</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Favicons -->
  <link href="/assets/img/logo SerbaBisa.png" rel="icon">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    *{box-sizing:border-box;margin:0;padding:0;}
    body{
      font-family:'Poppins',sans-serif;
      background:#ffffff;
      height:100vh;
      overflow:hidden;
    }

    .auth-page{
      position:relative;
      width:100%;
      height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
    }

    /* ILUSTRASI KIRI */
    .illustration-wrap{
      position:absolute;
      left:3%;
      bottom:0;
      width:45%;
      max-width:720px;
    }
    .illustration-wrap img{
      width:100%;
      height:auto;
      display:block;
    }

    /* PANEL BIRU KANAN */
    .blue-panel{
      position:absolute;
      top:0;
      bottom:0;
      right:-5%;
      width:50%;
      background:#171f91;
      border-radius:100px 0 0 100px;
      box-shadow:0 28px 80px rgba(0,0,0,0.25);
      display:flex;
      align-items:center;
      justify-content:center;
    }

    /* KARTU LOGIN */
    .login-card{
      width:78%;
      max-width:520px;
      background:#ffffff;
      border-radius:36px;
      padding:48px 44px 38px;
      box-shadow:0 24px 60px rgba(0,0,0,0.22);
    }

    .login-card h6{
      font-size:1rem;
      font-weight:400;
      text-align:center;
      margin-bottom:8px;
    }
    .login-card h1{
      font-size:2.6rem;
      text-align:center;
      margin-bottom:26px;
      font-weight:700;
    }

    .form-group{margin-bottom:20px;}
    label{display:block;font-size:1rem;font-weight:500;margin-bottom:8px;}
    .input-wrap{position:relative;}
    input[type="email"],input[type="password"]{
      width:100%;
      padding:14px 50px 14px 22px;
      border-radius:999px;
      border:1px solid #e1e1e1;
      font-size:1rem;
      outline:none;
    }
    input::placeholder{color:#b9b9b9;font-weight:300;}
    .input-icon-eye{
      position:absolute;right:18px;top:50%;transform:translateY(-50%);
      font-size:1rem;color:#b3b3b3;pointer-events:none;
    }

    .row-between{
      display:flex;justify-content:space-between;align-items:center;
      margin-top:4px;margin-bottom:22px;
    }
    .small-text{font-size:.9rem;color:#777;}
    .link-text{font-size:.9rem;color:#171f91;font-weight:500;text-decoration:none;}
    .link-text:hover{text-decoration:underline;}

    .btn-main{
      width:100%;
      border:none;
      border-radius:999px;
      background:#171f91;
      color:#fff;
      padding:14px;
      font-size:1rem;
      font-weight:500;
      cursor:pointer;
      box-shadow:0 12px 28px rgba(0,0,0,0.25);
      transition:.2s;
    }
    .btn-main:hover{background:#11156a;transform:translateY(-2px);}

    .or-line{
      text-align:center;font-size:.9rem;color:#8f8f8f;
      margin:18px 0 14px;position:relative;
    }
    .or-line::before,.or-line::after{
      content:"";position:absolute;top:50%;width:30%;height:1px;background:#e4e4e4;
    }
    .or-line::before{left:0;} .or-line::after{right:0;}

    .btn-google{
      width:100%;
      border-radius:999px;
      border:none;
      padding:12px 18px;
      font-size:1rem;
      display:flex;
      align-items:center;
      justify-content:center;
      gap:10px;
      background:#e7e9ff;
      color:#171f91;
      font-weight:500;
      cursor:pointer;
      transition:.2s;
    }
    .btn-google:hover{background:#dde0ff;}
    .google-logo{
      width:22px;height:22px;background:#fff;border-radius:50%;
      display:flex;align-items:center;justify-content:center;font-size:.9rem;
    }

    /* RESPONSIVE */
    @media (max-width: 992px){
      body{overflow:auto;}
      .illustration-wrap{display:none;}
      .blue-panel{
        position:static;width:100%;border-radius:0;
        height:auto;margin:0;box-shadow:none;padding:30px;
      }
      .login-card{
        width:90%;max-width:440px;margin:40px auto;
      }
    }
  </style>
</head>
<body>

<div class="auth-page">

  <!-- Ilustrasi -->
  <div class="illustration-wrap">
    <img src="/assets/img/illustration/pekerja.png" alt="Serba Bisa Illustration">
  </div>

  <!-- Panel biru + form -->
  <div class="blue-panel">
    <div class="login-card">
      <h6>Welcome to Serba Bisa</h6>
      <h1>Log in</h1>

      <form action="{{ route('login.post') }}" method="post">
    @csrf
    <div class="form-group">
        <label for="email">Email address</label>
        <div class="input-wrap">
            <input type="email" id="email" name="email" placeholder="Email address" value="{{ old('email') }}" required>
        </div>
        @error('email')
            <span style="color:red;font-size:0.85rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrap">
            <input type="password" id="password" name="password" placeholder="Password" required>
            <span class="input-icon-eye">&#128065;</span>
        </div>
        @error('password')
            <span style="color:red;font-size:0.85rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="row-between">
        <div class="small-text">
            No Account ? <a href="/register" class="link-text">Sign up</a>
        </div>
        <a href="#" class="link-text">Forgot Password?</a>
    </div>

    <button type="submit" class="btn-main">Log in</button>

    <div class="or-line">OR</div>

    <a href="/redirect" class="btn-google" style="text-decoration:none;display:inline-flex;">
        <span class="google-logo">G</span>
        <span>Login dengan Google</span>
    </a>
</form>
    </div>
  </div>

</div>

</body>
</html>



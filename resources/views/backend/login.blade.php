<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>IASSW Admin | Log in</title>
  <!-- Google Font: Source Sans Pro -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:ital,wght@0,300;0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body.login-page {
      font-family: "Source Sans Pro", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      background-color: #e9ecef;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .login-box {
      width: 100%;
      max-width: 400px;
    }
    .card-outline.card-primary {
      border-top: 3px solid #007bff !important;
      border-radius: 0.25rem;
      box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
      border-left: 0;
      border-right: 0;
      border-bottom: 0;
    }
    .card-header {
      background-color: transparent;
      border-bottom: 1px solid rgba(0,0,0,.125);
      padding: 1.25rem;
    }
    .login-logo-text {
      font-size: 1.85rem;
      font-weight: 300;
      color: #495057;
      text-decoration: none;
    }
    .login-logo-text b {
      font-weight: 700;
      color: #212529;
    }
    .login-box-msg {
      margin: 0;
      padding: 0 20px 20px;
      text-align: center;
      color: #6c757d;
      font-size: 0.95rem;
    }
    .input-group-text {
      background-color: transparent;
      color: #777;
      border-left: 0;
    }
    .form-control:focus {
      box-shadow: none;
      border-color: #80bdff;
    }
    .dev-hint {
      background: #f8f9fa;
      border: 1px dashed #ced4da;
      border-radius: 4px;
      padding: 10px 12px;
      font-size: 12px;
      color: #495057;
      margin-top: 16px;
    }
  </style>
</head>
<body class="hold-transition login-page">

<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <div class="mb-2">
        <img src="{{ asset('images/logo.svg') }}" alt="IASSW" style="height: 42px; width: auto;" onerror="this.style.display='none'">
      </div>
      <a href="{{ url('/') }}" class="login-logo-text"><b>IASSW</b> Staff Portal</a>
    </div>
    <div class="card-body p-4">
      <p class="login-box-msg text-muted mb-3" style="font-size: 13px;">Administrative access for authorized staff & editors</p>

      @if(session('status'))
        <div class="alert alert-success py-2 small mb-3"><i class="fas fa-check-circle me-1"></i> {{ session('status') }}</div>
      @endif

      @if(session('error'))
        <div class="alert alert-warning py-2 small mb-3"><i class="fas fa-exclamation-triangle me-1"></i> {{ session('error') }}</div>
      @endif

      <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        @if(request('redirect'))
          <input type="hidden" name="redirect" value="{{ request('redirect') }}">
        @endif

        <div class="input-group mb-3">
          <input type="email" name="email" value="{{ old('email') }}"
                 class="form-control @error('email') is-invalid @enderror"
                 placeholder="Staff Email" required autofocus>
          <span class="input-group-text"><i class="fas fa-envelope"></i></span>
          @error('email')
            <div class="invalid-feedback small">{{ $message }}</div>
          @enderror
        </div>

        <div class="input-group mb-3">
          <input type="password" name="password"
                 class="form-control @error('password') is-invalid @enderror"
                 placeholder="Password" required>
          <span class="input-group-text"><i class="fas fa-lock"></i></span>
          @error('password')
            <div class="invalid-feedback small">{{ $message }}</div>
          @enderror
        </div>

        <div class="row align-items-center mb-3">
          <div class="col-7">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
              <label class="form-check-label text-secondary small fw-semibold" for="remember">
                Remember Me
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-5">
            <button type="submit" class="btn btn-primary w-100 fw-semibold">
              <i class="fas fa-sign-in-alt me-1"></i> Sign In
            </button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      <div class="p-3 my-3 rounded" style="background: #f0fdf4; border: 1px solid #bbf7d0; font-size: 13px; text-align: center;">
        <span class="text-success fw-bold">Looking for Member Login?</span><br>
        <span class="text-muted" style="font-size: 12px;">Individual & Institutional Members sign in via the Member Portal:</span><br>
        <a href="{{ route('member.login') }}" class="btn btn-sm btn-outline-success mt-2 fw-semibold">
          <i class="fas fa-user-graduate me-1"></i> Go to Member Portal &rarr;
        </a>
      </div>

      <p class="mb-0 mt-3 text-center">
        <a href="{{ url('/') }}" class="text-decoration-none small"><i class="fas fa-arrow-left me-1"></i> Back to Public Website</a>
      </p>
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

</body>
</html>

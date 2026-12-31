<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Deploy Runner Authentication | IASSW Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ asset('css/admin.css') }}?v=3.2" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3" style="background: #f4f6f9;">
  <div class="card card-primary card-outline shadow-sm" style="max-width: 440px; width: 100%;">
    <div class="card-body p-4 text-center">
      <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary text-white mb-3 shadow-sm" style="width: 56px; height: 56px; font-size: 24px;">
        <i class="fas fa-terminal"></i>
      </div>
      <h4 class="fw-bold text-dark mb-1">Deploy &amp; Artisan Runner</h4>
      <p class="text-muted small mb-4">Enter the secret deployment key to access live database migrations, seeders, storage linking, and cache controls.</p>

      @if(session('error'))
        <div class="alert alert-danger py-2 small text-start">
          <i class="fas fa-exclamation-triangle me-1"></i> {{ session('error') }}
        </div>
      @endif

      <form method="POST" action="{{ route('deploy.runner.auth') }}">
        @csrf
        <div class="input-group mb-3">
          <span class="input-group-text bg-light"><i class="fas fa-key text-primary"></i></span>
          <input type="password" name="key" class="form-control" placeholder="Enter Deploy Secret Key" required autofocus>
        </div>
        <button type="submit" class="btn btn-primary w-100 fw-semibold">
          <i class="fas fa-unlock-alt me-1"></i> Authenticate &amp; Open Runner
        </button>
      </form>

      <div class="mt-3 pt-3 border-top small text-muted">
        Or <a href="{{ route('admin.login') }}" class="text-decoration-none fw-semibold">sign in to IASSW Admin</a> as Super Admin.
      </div>
    </div>
  </div>
</body>
</html>

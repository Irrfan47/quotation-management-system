<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="img/logo/logo.png" rel="icon">
  <title>Quotation Management System</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      border-radius: 1.25rem;
      box-shadow: 0 4px 32px rgba(30,64,175,0.10);
      background: #fff;
      padding: 2.5rem 2rem 2rem 2rem;
      max-width: 400px;
      width: 100%;
      margin: 2rem auto;
    }
    .brand-title {
      color: #1e40af;
      font-weight: 700;
      font-size: 2rem;
      margin-bottom: 0.25rem;
    }
    .subtitle {
      color: #64748b;
      font-size: 1rem;
      margin-bottom: 1.5rem;
    }
    .form-control:focus {
      border-color: #2563eb;
      box-shadow: 0 0 0 0.2rem rgba(37,99,235,.10);
    }
    .btn-primary {
      background: #2563eb;
      border: none;
    }
    .btn-primary:hover {
      background: #1e40af;
    }
    .input-group-text {
      background: #f1f5f9;
      border-right: 0;
      color: #2563eb;
    }
    .form-control {
      border-left: 0;
    }
    .logo-img {
      height: 150px;
      margin-bottom: 0.5rem;
    }
  </style>
</head>
<body>
  <main class="d-flex flex-column align-items-center justify-content-center w-100" style="min-height: 100vh;">
    <div class="login-card">
      <div class="text-center mb-4">
        <img src="img/logo/logo.png" alt="Logo" class="logo-img">
		  <div class="subtitle"><strong style="font-size: 1.2em;">Quotation Management System</strong></div>
        <div class="subtitle">Sign in to your account</div>
      </div>
      <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
        <div class="alert alert-danger" role="alert">Invalid username or password. Please try again.</div>
      <?php endif; ?>
      <form action="login-handler.php" method="post" autocomplete="off">
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fa fa-user"></i></span>
            <input type="text" class="form-control" name="username" id="username" placeholder="Enter your username" required autofocus>
          </div>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fa fa-lock"></i></span>
            <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password" required>
          </div>
        </div>
        <div class="d-grid">
          <button class="btn btn-primary btn-lg" type="submit">Sign in</button>
        </div>
      </form>
      <div class="text-center mt-3">
        <small class="text-muted">Default: admin / admin123 (password is now hashed)</small>
      </div>
    </div>
  </main>
  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login &mdash; Grand Azure Hotel</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="public/css/style.css" />
</head>
<body class="login-page">

<div class="login-card">
  <div class="login-logo">
    <div class="login-logo-icon"><i class="fas fa-hotel"></i></div>
    <h2>Grand Azure</h2>
    <p>Admin Portal</p>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger py-2 mb-3" style="font-size:.88rem;">
      <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <form action="index.php?page=admin&action=login-post" method="post">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <div class="input-group">
        <span class="input-group-text bg-white"><i class="fas fa-user" style="color:var(--gold);"></i></span>
        <input type="text" name="username" class="form-control border-start-0"
               placeholder="Enter username" autofocus required>
      </div>
    </div>
    <div class="mb-4">
      <label class="form-label">Password</label>
      <div class="input-group">
        <span class="input-group-text bg-white"><i class="fas fa-lock" style="color:var(--gold);"></i></span>
        <input type="password" name="password" id="pwd" class="form-control border-start-0"
               placeholder="Enter password" required>
        <button class="btn btn-outline-secondary" type="button"
                onclick="const p=document.getElementById('pwd');p.type=p.type==='password'?'text':'password'">
          <i class="fas fa-eye"></i>
        </button>
      </div>
    </div>
    <button type="submit" class="btn-gold w-100 py-3" style="border-radius:6px;">
      <i class="fas fa-sign-in-alt me-2"></i> Sign In to Dashboard
    </button>
  </form>

  <div class="text-center mt-4">
    <a href="index.php" style="color:var(--gray);font-size:.82rem;">
      <i class="fas fa-arrow-left me-1"></i> Return to Website
    </a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

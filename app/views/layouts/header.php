<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle ?? 'Grand Azure Hotel') ?> &mdash; Grand Azure Hotel &amp; Resort</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="public/css/style.css" />
</head>
<body>

<!-- ── Navigation ─────────────────────────────────────────────── -->
<nav class="navbar navbar-expand-lg site-nav">
  <div class="container">
    <a class="navbar-brand nav-brand" href="index.php">
      Grand <span>Azure</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link <?= (!isset($_GET['page']) || $_GET['page']==='home') ? 'active' : '' ?>" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= (($_GET['page']??'') === 'profile') ? 'active' : '' ?>" href="index.php?page=profile">Our Story</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= (($_GET['page']??'') === 'contact') ? 'active' : '' ?>" href="index.php?page=contact">Contact</a>
        </li>
        <li class="nav-item ms-lg-2">
          <a class="btn-gold rounded px-3 py-2" href="index.php?page=reservation" style="font-size:.78rem;">
            <i class="fas fa-calendar-check me-1"></i> Book Now
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

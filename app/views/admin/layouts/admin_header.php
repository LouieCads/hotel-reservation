<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($adminTitle ?? 'Admin') ?> &mdash; Grand Azure Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="public/css/style.css" />
</head>
<body class="admin-body">

<?php require_once 'app/views/admin/layouts/sidebar.php'; ?>

<!-- Topbar -->
<header class="admin-topbar">
  <div class="d-flex align-items-center gap-3">
    <button id="sidebarToggle" class="btn btn-sm d-lg-none" style="color:var(--primary);">
      <i class="fas fa-bars fa-lg"></i>
    </button>
    <div>
      <h1 class="page-title"><?= htmlspecialchars($adminTitle ?? 'Dashboard') ?></h1>
      <p class="page-sub mb-0"><?= htmlspecialchars($adminSub ?? '') ?></p>
    </div>
  </div>
  <div class="d-flex align-items-center gap-3">
    <span style="font-size:.85rem;color:var(--gray);">
      <i class="fas fa-user-shield me-1 text-gold"></i>
      <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>
    </span>
    <a href="index.php?page=admin&action=logout" class="btn btn-sm btn-outline-danger"
       data-confirm="Log out?">
      <i class="fas fa-sign-out-alt"></i>
    </a>
  </div>
</header>

<main class="admin-main">

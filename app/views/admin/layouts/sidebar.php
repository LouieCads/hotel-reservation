<aside class="admin-sidebar">
  <div class="sidebar-header">
    <div class="sidebar-brand">
      Grand Azure
      <span>Admin Dashboard</span>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="sidebar-section">Main</div>
    <a href="index.php?page=admin&action=dashboard" class="sidebar-link <?= (($_GET['action']??'dashboard')==='dashboard'||!isset($_GET['action'])) ? 'active' : '' ?>">
      <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>

    <div class="sidebar-section">Management</div>
    <a href="index.php?page=admin&action=rooms" class="sidebar-link <?= str_starts_with($_GET['action']??'','rooms') ? 'active' : '' ?>">
      <i class="fas fa-bed"></i> Rooms
    </a>
    <a href="index.php?page=admin&action=reservations" class="sidebar-link <?= str_starts_with($_GET['action']??'','reservations') ? 'active' : '' ?>">
      <i class="fas fa-calendar-check"></i> Reservations
    </a>
    <a href="index.php?page=admin&action=contacts" class="sidebar-link <?= str_starts_with($_GET['action']??'','contacts') ? 'active' : '' ?>">
      <i class="fas fa-envelope"></i> Messages
    </a>

    <div class="sidebar-section">Account</div>
    <a href="index.php" class="sidebar-link">
      <i class="fas fa-external-link-alt"></i> View Website
    </a>
    <a href="index.php?page=admin&action=logout" class="sidebar-link"
       data-confirm="Are you sure you want to log out?">
      <i class="fas fa-sign-out-alt"></i> Log Out
    </a>
  </nav>
</aside>

<?php
$adminTitle = 'Dashboard';
$adminSub   = 'Welcome back, ' . htmlspecialchars($_SESSION['admin_username'] ?? 'Admin');
require_once 'app/views/admin/layouts/admin_header.php';
?>

<div class="p-3">

  <!-- Stat Cards -->
  <div class="row g-3 mb-4">
    <?php
      $cards = [
        ['blue',  'fas fa-bed',           $totalRooms,          'Total Rooms'],
        ['gold',  'fas fa-calendar-check', $totalReservations,  'Total Reservations'],
        ['green', 'fas fa-clock',          $pendingReservations,'Pending'],
        ['green', 'fas fa-check-circle',   $confirmedRes,       'Confirmed'],
        ['red',   'fas fa-times-circle',   $cancelledRes,       'Cancelled'],
        ['purple','fas fa-envelope',       $totalContacts,      'Messages'],
      ];
      foreach($cards as [$color,$icon,$num,$label]):
    ?>
    <div class="col-6 col-lg-2">
      <div class="stat-card">
        <div class="stat-icon <?=$color?>"><i class="<?=$icon?>"></i></div>
        <div class="stat-info">
          <div class="number"><?=$num?></div>
          <div class="label"><?=$label?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Recent Reservations Table -->
  <div class="data-card mb-4">
    <div class="data-card-header">
      <h5><i class="fas fa-list me-2 text-gold"></i>Recent Reservations</h5>
      <a href="index.php?page=admin&action=reservations" class="btn btn-sm" style="background:var(--gold);color:var(--primary);font-size:.78rem;">View All</a>
    </div>
    <?php if (!empty($recentReservations)): ?>
    <div class="table-responsive">
      <table class="table table-custom">
        <thead>
          <tr>
            <th>#</th><th>Guest</th><th>Room</th><th>Check-In</th><th>Check-Out</th><th>Status</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($recentReservations as $r): ?>
          <tr>
            <td><?= str_pad($r['id'],6,'0',STR_PAD_LEFT) ?></td>
            <td>
              <strong><?= htmlspecialchars($r['guest_name']) ?></strong><br>
              <small style="color:var(--gray);"><?= htmlspecialchars($r['email']) ?></small>
            </td>
            <td><?= htmlspecialchars($r['room_name'] ?? 'N/A') ?></td>
            <td><?= date('d M Y', strtotime($r['check_in'])) ?></td>
            <td><?= date('d M Y', strtotime($r['check_out'])) ?></td>
            <td><span class="badge-pill badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
            <td>
              <a href="index.php?page=admin&action=reservations-view&id=<?=$r['id']?>" class="btn btn-sm btn-outline-secondary" title="View">
                <i class="fas fa-eye"></i>
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <div class="p-4 text-center text-muted">No reservations yet.</div>
    <?php endif; ?>
  </div>

  <!-- Quick Actions -->
  <div class="row g-3">
    <div class="col-md-4">
      <div class="data-card p-4 text-center h-100">
        <i class="fas fa-plus-circle fa-2x mb-3" style="color:var(--gold);"></i>
        <h6 style="color:var(--primary);">Add New Room</h6>
        <p style="font-size:.82rem;color:var(--gray);">Create and list a new room or suite.</p>
        <a href="index.php?page=admin&action=rooms-create" class="btn-gold" style="font-size:.78rem;">Add Room</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="data-card p-4 text-center h-100">
        <i class="fas fa-calendar-check fa-2x mb-3" style="color:var(--gold);"></i>
        <h6 style="color:var(--primary);">Manage Reservations</h6>
        <p style="font-size:.82rem;color:var(--gray);">View, confirm, or cancel bookings.</p>
        <a href="index.php?page=admin&action=reservations" class="btn-gold" style="font-size:.78rem;">View Bookings</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="data-card p-4 text-center h-100">
        <i class="fas fa-envelope fa-2x mb-3" style="color:var(--gold);"></i>
        <h6 style="color:var(--primary);">Contact Messages</h6>
        <p style="font-size:.82rem;color:var(--gray);">Read and respond to guest inquiries.</p>
        <a href="index.php?page=admin&action=contacts" class="btn-gold" style="font-size:.78rem;">View Messages</a>
      </div>
    </div>
  </div>

</div>

<?php require_once 'app/views/admin/layouts/admin_footer.php'; ?>

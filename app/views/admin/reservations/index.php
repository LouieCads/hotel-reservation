<?php
$adminTitle = 'Reservations';
$adminSub   = 'View and manage all guest bookings';
require_once 'app/views/admin/layouts/admin_header.php';
?>

<div class="p-3">

  <?php if ($message): ?>
    <div class="alert alert-success alert-auto shadow-sm">
      <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <div class="data-card">
    <div class="data-card-header">
      <h5><i class="fas fa-calendar-check me-2 text-gold"></i>All Reservations (<?= count($reservations) ?>)</h5>
      <!-- Status filter -->
      <div class="d-flex gap-2" style="font-size:.78rem;">
        <span class="badge-pill badge-pending">Pending</span>
        <span class="badge-pill badge-confirmed">Confirmed</span>
        <span class="badge-pill badge-cancelled">Cancelled</span>
      </div>
    </div>
    <?php if (!empty($reservations)): ?>
    <div class="table-responsive">
      <table class="table table-custom">
        <thead>
          <tr><th>#</th><th>Guest</th><th>Room</th><th>Check-In</th><th>Check-Out</th><th>Guests</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach($reservations as $r): ?>
          <tr>
            <td style="font-family:monospace;"><?= str_pad($r['id'],6,'0',STR_PAD_LEFT) ?></td>
            <td>
              <strong><?= htmlspecialchars($r['guest_name']) ?></strong><br>
              <small style="color:var(--gray);"><?= htmlspecialchars($r['email']) ?></small>
            </td>
            <td>
              <?= htmlspecialchars($r['room_name'] ?? 'N/A') ?>
              <?php if ($r['room_type']): ?>
                <br><small style="color:var(--gray);"><?= $r['room_type'] ?></small>
              <?php endif; ?>
            </td>
            <td><?= date('d M Y', strtotime($r['check_in'])) ?></td>
            <td><?= date('d M Y', strtotime($r['check_out'])) ?></td>
            <td><?= $r['guests'] ?></td>
            <td>
              <form action="index.php?page=admin&action=reservations-update-status" method="post" class="d-flex align-items-center gap-1">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <select name="status" class="form-select form-select-sm" style="font-size:.75rem;width:110px;"
                        onchange="this.form.submit()">
                  <?php foreach(['pending','confirmed','cancelled'] as $s): ?>
                    <option value="<?=$s?>" <?= $r['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                  <?php endforeach; ?>
                </select>
              </form>
            </td>
            <td>
              <div class="d-flex gap-1">
                <a href="index.php?page=admin&action=reservations-view&id=<?=$r['id']?>"
                   class="btn btn-sm btn-outline-secondary" title="View Details">
                  <i class="fas fa-eye"></i>
                </a>
                <a href="index.php?page=admin&action=reservations-delete&id=<?=$r['id']?>"
                   class="btn btn-sm btn-outline-danger" title="Delete"
                   data-confirm="Delete this reservation? This cannot be undone.">
                  <i class="fas fa-trash"></i>
                </a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <div class="p-5 text-center text-muted">
        <i class="fas fa-calendar-times fa-3x mb-3 d-block" style="color:var(--gold-lt);"></i>
        No reservations yet.
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once 'app/views/admin/layouts/admin_footer.php'; ?>

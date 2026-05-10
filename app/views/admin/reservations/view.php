<?php
$adminTitle = 'Reservation Details';
$adminSub   = 'Booking #' . str_pad($reservation['id'], 6, '0', STR_PAD_LEFT);
require_once 'app/views/admin/layouts/admin_header.php';
$nights = (int) round((strtotime($reservation['check_out']) - strtotime($reservation['check_in'])) / 86400);
?>

<div class="p-3">
  <div class="mb-3">
    <a href="index.php?page=admin&action=reservations" style="color:var(--gray);font-size:.88rem;">
      <i class="fas fa-arrow-left me-1"></i> Back to Reservations
    </a>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="admin-form-card">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h4 style="color:var(--primary);">Reservation #<?= str_pad($reservation['id'],6,'0',STR_PAD_LEFT) ?></h4>
            <small style="color:var(--gray);">Created: <?= date('d M Y, H:i', strtotime($reservation['created_at'])) ?></small>
          </div>
          <span class="badge-pill badge-<?= $reservation['status'] ?>" style="font-size:.85rem;">
            <?= ucfirst($reservation['status']) ?>
          </span>
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <div class="p-3 rounded" style="background:var(--light);">
              <h6 class="text-gold mb-2"><i class="fas fa-user me-1"></i>Guest Information</h6>
              <table style="font-size:.88rem;width:100%;">
                <tr><td style="color:var(--gray);padding:.3rem 0;">Name:</td><td><strong><?= htmlspecialchars($reservation['guest_name']) ?></strong></td></tr>
                <tr><td style="color:var(--gray);padding:.3rem 0;">Email:</td><td><?= htmlspecialchars($reservation['email']) ?></td></tr>
                <tr><td style="color:var(--gray);padding:.3rem 0;">Phone:</td><td><?= htmlspecialchars($reservation['phone']) ?></td></tr>
                <tr><td style="color:var(--gray);padding:.3rem 0;">Guests:</td><td><?= $reservation['guests'] ?> person(s)</td></tr>
              </table>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-3 rounded" style="background:var(--light);">
              <h6 class="text-gold mb-2"><i class="fas fa-bed me-1"></i>Room & Dates</h6>
              <table style="font-size:.88rem;width:100%;">
                <tr><td style="color:var(--gray);padding:.3rem 0;">Room:</td><td><strong><?= htmlspecialchars($reservation['room_name'] ?? 'N/A') ?></strong></td></tr>
                <tr><td style="color:var(--gray);padding:.3rem 0;">Type:</td><td><?= htmlspecialchars($reservation['room_type'] ?? 'N/A') ?></td></tr>
                <tr><td style="color:var(--gray);padding:.3rem 0;">Check-In:</td><td><?= date('d M Y', strtotime($reservation['check_in'])) ?></td></tr>
                <tr><td style="color:var(--gray);padding:.3rem 0;">Check-Out:</td><td><?= date('d M Y', strtotime($reservation['check_out'])) ?></td></tr>
                <tr><td style="color:var(--gray);padding:.3rem 0;">Nights:</td><td><?= $nights ?></td></tr>
              </table>
            </div>
          </div>
          <?php if ($reservation['special_requests']): ?>
          <div class="col-12">
            <div class="p-3 rounded" style="background:#fff8e1;border:1px solid #ffe082;">
              <h6 style="color:#856404;margin-bottom:.5rem;"><i class="fas fa-comment me-1"></i>Special Requests</h6>
              <p style="font-size:.88rem;margin:0;"><?= nl2br(htmlspecialchars($reservation['special_requests'])) ?></p>
            </div>
          </div>
          <?php endif; ?>
          <?php if (!empty($reservation['room_price']) && $nights > 0): ?>
          <div class="col-12">
            <div class="p-3 rounded" style="background:var(--primary);color:#fff;">
              <div class="d-flex justify-content-between align-items-center">
                <span><i class="fas fa-receipt me-2"></i>Estimated Total</span>
                <strong style="color:var(--gold);font-size:1.3rem;">
                  $<?= number_format($reservation['room_price'] * $nights, 2) ?>
                </strong>
              </div>
              <small style="opacity:.6;">$<?= number_format($reservation['room_price'],2) ?>/night × <?=$nights?> nights</small>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Update Status -->
    <div class="col-lg-4">
      <div class="admin-form-card">
        <h6 style="color:var(--primary);margin-bottom:1rem;"><i class="fas fa-sync-alt me-1 text-gold"></i>Update Status</h6>
        <form action="index.php?page=admin&action=reservations-update-status" method="post">
          <input type="hidden" name="id" value="<?= $reservation['id'] ?>">
          <div class="mb-3">
            <select name="status" class="form-select">
              <?php foreach(['pending','confirmed','cancelled'] as $s): ?>
                <option value="<?=$s?>" <?= $reservation['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="btn-gold w-100 py-2">
            <i class="fas fa-save me-1"></i> Update Status
          </button>
        </form>
        <hr>
        <a href="index.php?page=admin&action=reservations-delete&id=<?=$reservation['id']?>"
           class="btn btn-outline-danger w-100"
           data-confirm="Permanently delete this reservation?">
          <i class="fas fa-trash me-1"></i> Delete Reservation
        </a>
      </div>
    </div>
  </div>
</div>

<?php require_once 'app/views/admin/layouts/admin_footer.php'; ?>

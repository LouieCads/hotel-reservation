<?php $pageTitle = 'Reservation Confirmed'; ?>
<?php require_once 'app/views/layouts/header.php'; ?>

<div style="margin-top:76px;background:var(--light);">

<section class="confirmation-section">
  <div class="container">
    <div class="confirm-card">
      <div class="confirm-icon"><i class="fas fa-check"></i></div>
      <h2 style="color:var(--primary);">Reservation Confirmed!</h2>
      <p style="color:var(--gray);">Thank you, <strong><?= htmlspecialchars($reservation['guest_name']) ?></strong>! Your reservation has been received and is pending confirmation from our team. We will contact you within 2 hours.</p>

      <div class="confirm-id">
        #<?= str_pad($reservation['id'], 6, '0', STR_PAD_LEFT) ?>
      </div>
      <p style="font-size:.82rem;color:var(--gray);">Reservation ID — save this for your records.</p>

      <table class="detail-table">
        <tr><td>Room</td><td><strong><?= htmlspecialchars($reservation['room_name'] ?? 'N/A') ?></strong></td></tr>
        <tr><td>Room Type</td><td><?= htmlspecialchars($reservation['room_type'] ?? 'N/A') ?></td></tr>
        <tr><td>Check-In</td><td><?= date('D, d M Y', strtotime($reservation['check_in'])) ?></td></tr>
        <tr><td>Check-Out</td><td><?= date('D, d M Y', strtotime($reservation['check_out'])) ?></td></tr>
        <?php
          $nights = (int) round((strtotime($reservation['check_out']) - strtotime($reservation['check_in'])) / 86400);
        ?>
        <tr><td>Duration</td><td><?= $nights ?> night<?= $nights != 1 ? 's' : '' ?></td></tr>
        <tr><td>Guests</td><td><?= $reservation['guests'] ?></td></tr>
        <tr><td>Email</td><td><?= htmlspecialchars($reservation['email']) ?></td></tr>
        <tr><td>Phone</td><td><?= htmlspecialchars($reservation['phone']) ?></td></tr>
        <?php if ($reservation['special_requests']): ?>
        <tr><td>Special Requests</td><td><?= htmlspecialchars($reservation['special_requests']) ?></td></tr>
        <?php endif; ?>
        <?php if (!empty($reservation['room_price']) && $nights > 0): ?>
        <tr>
          <td><strong>Estimated Total</strong></td>
          <td><strong style="color:var(--gold);">$<?= number_format($reservation['room_price'] * $nights, 2) ?></strong></td>
        </tr>
        <?php endif; ?>
        <tr>
          <td>Status</td>
          <td><span class="badge badge-pill badge-pending" style="font-size:.8rem;">Pending Confirmation</span></td>
        </tr>
      </table>

      <div class="alert" style="background:rgba(201,168,76,.1);border:1px solid var(--gold);border-radius:6px;font-size:.85rem;text-align:left;">
        <i class="fas fa-info-circle text-gold me-2"></i>
        A confirmation email will be sent to <strong><?= htmlspecialchars($reservation['email']) ?></strong>. Our team will contact you shortly to finalise your booking.
      </div>

      <div class="d-flex gap-3 justify-content-center flex-wrap mt-3">
        <a href="index.php" class="btn-gold">Return to Home</a>
        <a href="index.php?page=reservation" class="btn-outline-gold">Make Another Reservation</a>
      </div>
    </div>
  </div>
</section>

</div>

<?php require_once 'app/views/layouts/footer.php'; ?>

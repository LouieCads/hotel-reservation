<?php $pageTitle = 'Make a Reservation'; ?>
<?php require_once 'app/views/layouts/header.php'; ?>

<div class="page-hero page-hero-reservation">
  <div class="page-hero-content">
    <h1>Reserve Your Room</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Reservation</li>
      </ol>
    </nav>
  </div>
</div>

<section class="reservation-section" style="background:var(--light);">
  <div class="container">
    <div class="row g-5">

      <!-- Form -->
      <div class="col-lg-8">
        <div class="form-card">
          <h3>Book Your Stay</h3>
          <p class="subtitle">Fill in the details below and we will confirm your reservation within 2 hours.</p>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-auto">
              <i class="fas fa-exclamation-circle me-2"></i>
              Please fix the errors below before submitting.
            </div>
          <?php endif; ?>

          <form action="index.php?page=reservation&action=store" method="post" id="reservationForm">

            <!-- Step 1: Select Room -->
            <h6 class="mb-3" style="color:var(--primary);font-family:'Inter',sans-serif;font-weight:700;font-size:.82rem;text-transform:uppercase;letter-spacing:1px;">
              <span class="badge me-2" style="background:var(--gold);color:var(--primary);">1</span> Select a Room
            </h6>
            <?php if (empty($rooms)): ?>
              <div class="alert alert-warning">No rooms available at the moment. Please check back soon.</div>
            <?php else: ?>
              <?php foreach($rooms as $room): ?>
                <?php $sel = (($old['room_id'] ?? 0) == $room['id']); ?>
                <label class="room-pick-card <?= $sel ? 'selected' : '' ?>" data-price="<?= $room['price'] ?>">
                  <input type="radio" name="room_id" value="<?= $room['id'] ?>"
                         <?= $sel ? 'checked' : '' ?> required>
                  <img class="room-pick-img"
                       src="<?= htmlspecialchars($room['image'] ?: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=200&q=60') ?>"
                       alt="<?= htmlspecialchars($room['name']) ?>">
                  <div class="room-pick-info">
                    <h6><?= htmlspecialchars($room['name']) ?></h6>
                    <small>
                      <span class="badge me-1" style="background:var(--gold);color:var(--primary);font-size:.68rem;"><?= $room['type'] ?></span>
                      <i class="fas fa-users me-1"></i>Up to <?= $room['capacity'] ?> guests
                    </small>
                  </div>
                  <div class="room-pick-price">$<?= number_format($room['price'], 2) ?><br><span style="font-size:.72rem;font-weight:400;color:var(--gray);">per night</span></div>
                </label>
              <?php endforeach; ?>
            <?php endif; ?>
            <?php if (!empty($errors['room_id'])): ?><div class="text-danger small mb-2"><?= $errors['room_id'] ?></div><?php endif; ?>

            <hr class="my-4">

            <!-- Step 2: Dates -->
            <h6 class="mb-3" style="color:var(--primary);font-family:'Inter',sans-serif;font-weight:700;font-size:.82rem;text-transform:uppercase;letter-spacing:1px;">
              <span class="badge me-2" style="background:var(--gold);color:var(--primary);">2</span> Select Dates
            </h6>
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">Check-In Date</label>
                <input type="date" name="check_in" id="check_in" class="form-control <?= !empty($errors['check_in']) ? 'is-invalid' : '' ?>"
                       value="<?= htmlspecialchars($old['check_in'] ?? '') ?>" required>
                <?php if (!empty($errors['check_in'])): ?><div class="invalid-feedback"><?= $errors['check_in'] ?></div><?php endif; ?>
              </div>
              <div class="col-md-4">
                <label class="form-label">Check-Out Date</label>
                <input type="date" name="check_out" id="check_out" class="form-control <?= !empty($errors['check_out']) ? 'is-invalid' : '' ?>"
                       value="<?= htmlspecialchars($old['check_out'] ?? '') ?>" required>
                <?php if (!empty($errors['check_out'])): ?><div class="invalid-feedback"><?= $errors['check_out'] ?></div><?php endif; ?>
              </div>
              <div class="col-md-4">
                <label class="form-label">Number of Guests</label>
                <select name="guests" id="guests" class="form-select">
                  <?php for($i=1;$i<=6;$i++): ?>
                    <option value="<?=$i?>" <?= (($old['guests'] ?? 1) == $i) ? 'selected' : '' ?>><?=$i?> Guest<?=$i>1?'s':''?></option>
                  <?php endfor; ?>
                </select>
              </div>
            </div>

            <hr class="my-4">

            <!-- Step 3: Guest Details -->
            <h6 class="mb-3" style="color:var(--primary);font-family:'Inter',sans-serif;font-weight:700;font-size:.82rem;text-transform:uppercase;letter-spacing:1px;">
              <span class="badge me-2" style="background:var(--gold);color:var(--primary);">3</span> Guest Information
            </h6>
            <div class="row g-3">
              <div class="col-md-12">
                <label class="form-label">Full Name</label>
                <input type="text" name="guest_name" class="form-control <?= !empty($errors['guest_name']) ? 'is-invalid' : '' ?>"
                       placeholder="e.g. John Smith"
                       value="<?= htmlspecialchars($old['guest_name'] ?? '') ?>" required>
                <?php if (!empty($errors['guest_name'])): ?><div class="invalid-feedback"><?= $errors['guest_name'] ?></div><?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                       placeholder="john@example.com"
                       value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                <?php if (!empty($errors['email'])): ?><div class="invalid-feedback"><?= $errors['email'] ?></div><?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control <?= !empty($errors['phone']) ? 'is-invalid' : '' ?>"
                       placeholder="+1 (555) 000-0000"
                       value="<?= htmlspecialchars($old['phone'] ?? '') ?>" required>
                <?php if (!empty($errors['phone'])): ?><div class="invalid-feedback"><?= $errors['phone'] ?></div><?php endif; ?>
              </div>
              <div class="col-12">
                <label class="form-label">Special Requests <span style="color:var(--gray);font-weight:400;">(optional)</span></label>
                <textarea name="special_requests" class="form-control" rows="3"
                          placeholder="e.g. early check-in, dietary requirements, special occasion..."><?= htmlspecialchars($old['special_requests'] ?? '') ?></textarea>
              </div>
            </div>

            <div class="mt-4 d-flex align-items-center gap-3 flex-wrap">
              <button type="submit" class="btn-gold px-4 py-3">
                <i class="fas fa-check-circle me-2"></i> Confirm Reservation
              </button>
              <small style="color:var(--gray);">
                <i class="fas fa-lock me-1 text-gold"></i>
                Your information is secure and encrypted.
              </small>
            </div>
          </form>
        </div>
      </div>

      <!-- Summary -->
      <div class="col-lg-4">
        <div class="summary-box">
          <h4><i class="fas fa-receipt me-2"></i>Booking Summary</h4>
          <div class="summary-row"><span>Room:</span> <span id="sum-room">—</span></div>
          <div class="summary-row"><span>Duration:</span> <span id="sum-nights">—</span></div>
          <div class="summary-row"><span>Guests:</span> <span id="sum-guests">—</span></div>
          <div class="summary-total">
            <div class="summary-row">
              <span>Total:</span>
              <span class="price" id="sum-total">—</span>
            </div>
          </div>
          <hr style="border-color:rgba(255,255,255,.15);">
          <ul style="font-size:.82rem;opacity:.8;padding-left:1rem;margin:0;">
            <li>Free cancellation up to 48h before</li>
            <li>Complimentary breakfast included</li>
            <li>Confirmation sent via email</li>
          </ul>
        </div>

        <!-- Hotel Info card -->
        <div class="mt-3 p-3 bg-white rounded shadow-sm">
          <h6 style="color:var(--primary);font-size:.85rem;font-weight:700;">Need Help?</h6>
          <p style="font-size:.82rem;color:var(--gray);margin-bottom:.5rem;">Our reservations team is available 24/7.</p>
          <a href="tel:+18005550000" style="color:var(--gold);font-weight:700;font-size:.9rem;display:block;margin-bottom:.3rem;">
            <i class="fas fa-phone me-1"></i> +1 (800) 555-AZURE
          </a>
          <a href="index.php?page=contact" style="color:var(--primary);font-size:.82rem;">
            <i class="fas fa-envelope me-1"></i> Send a message
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once 'app/views/layouts/footer.php'; ?>

<?php $pageTitle = 'Contact Us'; ?>
<?php require_once 'app/views/layouts/header.php'; ?>

<div class="page-hero page-hero-contact">
  <div class="page-hero-content">
    <h1>Get in Touch</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Contact</li>
      </ol>
    </nav>
  </div>
</div>

<section class="contact-section" style="background:var(--light);">
  <div class="container">

    <?php if ($success): ?>
      <div class="alert alert-success alert-auto shadow-sm mb-4">
        <i class="fas fa-check-circle me-2"></i>
        <strong>Message sent!</strong> Thank you for reaching out. Our team will respond within 24 hours.
      </div>
    <?php endif; ?>

    <div class="row g-4">

      <!-- Info Card -->
      <div class="col-lg-4">
        <div class="contact-info-card">
          <h3>Contact Information</h3>

          <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="contact-text">
              <h6>Address</h6>
              <p>1 Azure Boulevard, Seaside City<br>Coastal Province, 10001</p>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-phone"></i></div>
            <div class="contact-text">
              <h6>Phone</h6>
              <p>+1 (800) 555-AZURE<br>+1 (555) 123-4567</p>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
            <div class="contact-text">
              <h6>Email</h6>
              <p>hello@grandazure.com<br>reservations@grandazure.com</p>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-clock"></i></div>
            <div class="contact-text">
              <h6>Front Desk Hours</h6>
              <p>24 hours / 7 days a week</p>
            </div>
          </div>

          <div class="social-links">
            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
          </div>

          <div class="map-box mt-3">
            <div class="text-center">
              <i class="fas fa-map-marker-alt fa-2x mb-2 d-block" style="color:var(--gold);"></i>
              <span>1 Azure Boulevard, Seaside City</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-8">
        <div class="form-card">
          <h3>Send Us a Message</h3>
          <p class="subtitle">Have a question or special request? We would love to hear from you.</p>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-auto">
              <i class="fas fa-exclamation-circle me-2"></i>
              Please fix the errors highlighted below.
            </div>
          <?php endif; ?>

          <form action="index.php?page=contact&action=store" method="post">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Your Name</label>
                <input type="text" name="name" class="form-control <?= !empty($errors['name']) ? 'is-invalid' : '' ?>"
                       placeholder="John Smith"
                       value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>
                <?php if (!empty($errors['name'])): ?><div class="invalid-feedback"><?= $errors['name'] ?></div><?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                       placeholder="john@example.com"
                       value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                <?php if (!empty($errors['email'])): ?><div class="invalid-feedback"><?= $errors['email'] ?></div><?php endif; ?>
              </div>
              <div class="col-12">
                <label class="form-label">Subject</label>
                <select name="subject" class="form-select <?= !empty($errors['subject']) ? 'is-invalid' : '' ?>">
                  <option value="" disabled <?= empty($old['subject']) ? 'selected' : '' ?>>Select a topic...</option>
                  <?php
                    $subjects = ['Reservation Inquiry','Room Information','Spa & Wellness','Dining & Restaurants','Events & Weddings','Feedback','General Inquiry'];
                    foreach($subjects as $s):
                  ?>
                    <option value="<?=$s?>" <?= (($old['subject']??'') === $s) ? 'selected' : '' ?>><?=$s?></option>
                  <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['subject'])): ?><div class="invalid-feedback"><?= $errors['subject'] ?></div><?php endif; ?>
              </div>
              <div class="col-12">
                <label class="form-label">Your Message</label>
                <textarea name="message" rows="6" class="form-control <?= !empty($errors['message']) ? 'is-invalid' : '' ?>"
                          placeholder="Tell us how we can help you..."><?= htmlspecialchars($old['message'] ?? '') ?></textarea>
                <?php if (!empty($errors['message'])): ?><div class="invalid-feedback"><?= $errors['message'] ?></div><?php endif; ?>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-gold px-4 py-3">
                  <i class="fas fa-paper-plane me-2"></i> Send Message
                </button>
              </div>
            </div>
          </form>
        </div>

        <!-- FAQ Strip -->
        <div class="mt-4 form-card">
          <h5 style="color:var(--primary);margin-bottom:1.2rem;">Frequently Asked Questions</h5>
          <?php
            $faqs = [
              ['What is your check-in and check-out time?','Check-in is from 3:00 PM and check-out is until 12:00 PM noon. Early check-in and late check-out are subject to availability.'],
              ['Do you offer airport transfers?','Yes! We offer complimentary luxury airport transfers for guests in Suite and Presidential categories, and at a charge for other room types.'],
              ['Is breakfast included?','All room types include our signature continental breakfast. Full buffet breakfast is included for Deluxe rooms and above.'],
            ];
            foreach($faqs as [$q,$a]):
          ?>
          <div class="mb-3">
            <p style="font-weight:600;color:var(--primary);margin-bottom:.3rem;font-size:.92rem;">
              <i class="fas fa-question-circle text-gold me-2"></i><?=$q?>
            </p>
            <p style="color:var(--gray);font-size:.88rem;margin-left:1.6rem;"><?=$a?></p>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once 'app/views/layouts/footer.php'; ?>

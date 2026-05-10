<?php $pageTitle = 'Luxury Hotel & Resort'; ?>
<?php require_once 'app/views/layouts/header.php'; ?>

<!-- ── Hero ──────────────────────────────────────────────────────── -->
<section class="hero">
  <div class="hero-content">
    <p class="hero-eyebrow"><i class="fas fa-star me-1"></i> 5-Star Luxury Experience</p>
    <h1>Where Every Stay<br>Becomes a Story</h1>
    <p>Discover unparalleled luxury at Grand Azure Hotel &amp; Resort — your sanctuary by the sea, where world-class service meets breathtaking beauty.</p>
    <div class="hero-btns">
      <a href="index.php?page=reservation" class="btn-gold">Book Your Stay</a>
      <a href="index.php?page=profile" class="btn-outline-gold">Discover More</a>
    </div>
  </div>
  <div class="hero-scroll"><i class="fas fa-chevron-down"></i></div>
</section>

<!-- ── Quick Book Strip ───────────────────────────────────────────── -->
<div class="bg-white py-3 shadow-sm">
  <div class="container">
    <form action="index.php" method="get" class="row g-2 align-items-end">
      <input type="hidden" name="page" value="reservation">
      <div class="col-6 col-md-3">
        <label class="form-label mb-1" style="font-size:.78rem;font-weight:600;color:#0f2340;">CHECK-IN</label>
        <input type="date" name="ci" class="form-control form-control-sm">
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label mb-1" style="font-size:.78rem;font-weight:600;color:#0f2340;">CHECK-OUT</label>
        <input type="date" name="co" class="form-control form-control-sm">
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label mb-1" style="font-size:.78rem;font-weight:600;color:#0f2340;">GUESTS</label>
        <select name="guests" class="form-select form-select-sm">
          <?php for($i=1;$i<=6;$i++): ?><option><?=$i?></option><?php endfor; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <button type="submit" class="btn-gold w-100 py-2" style="font-size:.78rem;">
          <i class="fas fa-search me-1"></i> Search
        </button>
      </div>
      <div class="col-md-2 text-muted" style="font-size:.78rem;">
        <i class="fas fa-shield-alt text-gold me-1"></i> Free cancellation
      </div>
    </form>
  </div>
</div>

<!-- ── Features ───────────────────────────────────────────────────── -->
<section class="features-section">
  <div class="container">
    <div class="section-header">
      <p class="eyebrow">Why Choose Us</p>
      <h2>The Grand Azure Experience</h2>
      <div class="divider"></div>
      <p>Every detail is crafted to exceed your expectations and create memories that last a lifetime.</p>
    </div>
    <div class="row g-4">
      <?php
        $features = [
          ['fas fa-concierge-bell','24/7 Concierge','Our dedicated team is available around the clock to fulfil your every request.'],
          ['fas fa-utensils','Fine Dining','Award-winning chefs curate exceptional menus from the finest local and international ingredients.'],
          ['fas fa-spa','Luxury Spa','Rejuvenate in our world-class spa featuring signature treatments and thermal pools.'],
          ['fas fa-swimming-pool','Infinity Pool','Our stunning rooftop infinity pool offers panoramic views of the ocean and city skyline.'],
          ['fas fa-wifi','Complimentary Wi-Fi','Stay connected with high-speed fibre internet throughout the entire resort.'],
          ['fas fa-car','Valet Parking','Complimentary valet parking and luxury airport transfer services.'],
        ];
        foreach($features as [$icon, $title, $desc]):
      ?>
      <div class="col-md-4 col-sm-6">
        <div class="feature-card">
          <div class="feature-icon"><i class="<?=$icon?>"></i></div>
          <h4><?=$title?></h4>
          <p><?=$desc?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Featured Rooms ─────────────────────────────────────────────── -->
<section class="rooms-section">
  <div class="container">
    <div class="section-header">
      <p class="eyebrow">Accommodations</p>
      <h2>Our Signature Rooms</h2>
      <div class="divider"></div>
      <p>Choose from our curated collection of elegantly appointed rooms and suites, each designed to provide the ultimate comfort.</p>
    </div>
    <div class="row g-4">
      <?php if (!empty($featuredRooms)): ?>
        <?php foreach($featuredRooms as $room): ?>
        <div class="col-lg-4 col-md-6">
          <div class="room-card">
            <div class="img-wrap">
              <img src="<?= htmlspecialchars($room['image'] ?: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80') ?>"
                   alt="<?= htmlspecialchars($room['name']) ?>" loading="lazy">
            </div>
            <div class="card-body">
              <span class="room-type-badge"><?= htmlspecialchars($room['type']) ?></span>
              <h5><?= htmlspecialchars($room['name']) ?></h5>
              <div class="room-meta">
                <span><i class="fas fa-users"></i> Up to <?= $room['capacity'] ?> guests</span>
                <span><i class="fas fa-expand-arrows-alt"></i> Ensuite Bath</span>
              </div>
              <p><?= htmlspecialchars(substr($room['description'], 0, 100)) ?>...</p>
              <div class="d-flex align-items-center justify-content-between mt-3">
                <div class="room-price">$<?= number_format($room['price'], 2) ?><span>/night</span></div>
                <a href="index.php?page=reservation" class="btn btn-sm btn-outline-secondary" style="border-color:#c9a84c;color:#c9a84c;font-size:.78rem;">
                  Reserve
                </a>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center py-5 text-muted">
          <i class="fas fa-bed fa-3x mb-3 d-block" style="color:#c9a84c;"></i>
          No rooms available yet. <a href="index.php?page=admin&action=rooms-create">Add rooms in Admin</a>.
        </div>
      <?php endif; ?>
    </div>
    <div class="text-center mt-5">
      <a href="index.php?page=reservation" class="btn-gold">View All Rooms &amp; Book</a>
    </div>
  </div>
</section>

<!-- ── Stats ─────────────────────────────────────────────────────── -->
<section class="stats-section">
  <div class="container">
    <div class="row g-4 text-center">
      <?php
        $stats = [
          ['25+','Years of Excellence'],['350+','Luxury Rooms'],
          ['98%','Guest Satisfaction'],['50+','Awards Won'],
        ];
        foreach($stats as [$n,$l]):
      ?>
      <div class="col-6 col-md-3">
        <div class="stat-item">
          <div class="stat-number"><?=$n?></div>
          <div class="stat-label"><?=$l?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Testimonials ───────────────────────────────────────────────── -->
<section class="testimonials-section">
  <div class="container">
    <div class="section-header">
      <p class="eyebrow">Guest Reviews</p>
      <h2>What Our Guests Say</h2>
      <div class="divider"></div>
    </div>
    <div class="row g-4">
      <?php
        $testimonials = [
          ['An absolutely extraordinary stay. The staff anticipated our every need. The ocean-view suite was breathtaking.','Sarah & James T.','Honeymoon Suite','https://i.pravatar.cc/80?img=5'],
          ['Grand Azure redefined luxury for us. The spa, the dining, the service — everything was flawless. We will return!','Michael R.','Presidential Suite','https://i.pravatar.cc/80?img=12'],
          ['We have stayed at many five-star hotels around the world. Grand Azure stands apart. Pure perfection.','Dr. Elena M.','Garden Deluxe','https://i.pravatar.cc/80?img=9'],
        ];
        foreach($testimonials as [$text, $name, $room, $img]):
      ?>
      <div class="col-md-4">
        <div class="testi-card">
          <div class="testi-stars">
            <?php for($i=0;$i<5;$i++) echo '<i class="fas fa-star"></i>'; ?>
          </div>
          <p style="font-size:.92rem;color:#444;"><?= $text ?></p>
          <div class="testi-author">
            <img src="<?=$img?>" alt="<?=$name?>">
            <div>
              <h6><?=$name?></h6>
              <small><?=$room?></small>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── CTA ───────────────────────────────────────────────────────── -->
<section class="cta-section">
  <div class="container">
    <p class="eyebrow" style="letter-spacing:4px;font-size:.78rem;text-transform:uppercase;color:var(--gold);margin-bottom:.5rem;">Limited Availability</p>
    <h2>Begin Your Luxury Journey</h2>
    <p>Reserve your room today and receive complimentary breakfast and early check-in.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="index.php?page=reservation" class="btn-gold">Reserve Now</a>
      <a href="index.php?page=contact" class="btn-outline-gold">Contact Us</a>
    </div>
  </div>
</section>

<?php require_once 'app/views/layouts/footer.php'; ?>

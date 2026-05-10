<?php $pageTitle = "Our Story"; ?>
<?php require_once 'app/views/layouts/header.php'; ?>

<!-- ── Page Hero ─────────────────────────────────────────────────── -->
<div class="page-hero page-hero-profile">
  <div class="page-hero-content">
    <h1>Our Story</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Company Profile</li>
      </ol>
    </nav>
  </div>
</div>

<!-- ── About Section ──────────────────────────────────────────────── -->
<section class="about-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="about-img-wrap">
          <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=900&q=80"
               alt="Grand Azure Hotel Exterior" class="img-fluid">
        </div>
      </div>
      <div class="col-lg-6">
        <p class="eyebrow" style="font-size:.75rem;letter-spacing:4px;text-transform:uppercase;color:var(--gold);font-family:'Inter',sans-serif;">Est. 1998</p>
        <h2 class="mb-3" style="color:var(--primary);">A Legacy of<br>Unmatched Luxury</h2>
        <div style="width:56px;height:3px;background:var(--gold);margin-bottom:1.5rem;"></div>
        <p style="color:var(--gray);margin-bottom:1.2rem;">
          Grand Azure Hotel &amp; Resort was founded in 1998 with a singular vision: to create a sanctuary where luxury, nature, and human connection converge seamlessly. Nestled along a pristine coastline, our resort has welcomed dignitaries, celebrities, and discerning travellers from every corner of the globe.
        </p>
        <p style="color:var(--gray);margin-bottom:2rem;">
          Over 25 years of relentless pursuit of excellence have earned us recognition as one of the world's finest resort destinations, with accolades from Forbes Travel Guide, Condé Nast Traveler, and the World Travel Awards.
        </p>
        <div class="value-item">
          <div class="value-icon"><i class="fas fa-trophy"></i></div>
          <div><strong>50+ International Awards</strong><br><small style="color:var(--gray);">Consistently ranked among the top luxury hotels worldwide</small></div>
        </div>
        <div class="value-item">
          <div class="value-icon"><i class="fas fa-leaf"></i></div>
          <div><strong>Eco-Certified Property</strong><br><small style="color:var(--gray);">Committed to sustainable luxury and responsible tourism</small></div>
        </div>
        <div class="value-item">
          <div class="value-icon"><i class="fas fa-heart"></i></div>
          <div><strong>98% Guest Satisfaction</strong><br><small style="color:var(--gray);">Dedicated to creating personalised experiences every time</small></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Mission / Vision ───────────────────────────────────────────── -->
<section class="section-pad" style="background:var(--light);">
  <div class="container">
    <div class="section-header">
      <p class="eyebrow">Our Purpose</p>
      <h2>Mission &amp; Vision</h2>
      <div class="divider"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="mission-card">
          <h4><i class="fas fa-bullseye me-2"></i>Our Mission</h4>
          <p>To deliver extraordinary guest experiences by blending timeless elegance with modern luxury, creating a home away from home for each and every visitor.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mission-card" style="background:var(--gold);color:var(--primary);">
          <h4 style="color:var(--primary);"><i class="fas fa-eye me-2"></i>Our Vision</h4>
          <p style="opacity:.9;">To be the world's most celebrated luxury resort destination, setting the global benchmark for hospitality, sustainability, and innovation.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mission-card">
          <h4><i class="fas fa-gem me-2"></i>Our Values</h4>
          <p>Excellence in every detail. Integrity in every interaction. Innovation in every experience. Sustainability in every decision.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Team Section ───────────────────────────────────────────────── -->
<section class="team-section">
  <div class="container">
    <div class="section-header">
      <p class="eyebrow">The People Behind the Magic</p>
      <h2>Meet Our Leadership</h2>
      <div class="divider"></div>
      <p>Our passionate team of hospitality professionals brings decades of combined experience to craft your perfect stay.</p>
    </div>
    <div class="row g-4 justify-content-center">
      <?php
        $team = [
          ['https://i.pravatar.cc/400?img=33','Alexander Sterling','General Manager & Founder'],
          ['https://i.pravatar.cc/400?img=25','Isabelle Laurent','Director of Guest Experience'],
          ['https://i.pravatar.cc/400?img=53','Marco Russo','Executive Chef & Culinary Director'],
          ['https://i.pravatar.cc/400?img=16','Priya Sharma','Head of Spa & Wellness'],
        ];
        foreach($team as [$img,$name,$role]):
      ?>
      <div class="col-sm-6 col-lg-3">
        <div class="team-card">
          <img src="<?=$img?>" alt="<?=$name?>">
          <div class="team-info">
            <h5><?=$name?></h5>
            <p><?=$role?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Gallery Strip ──────────────────────────────────────────────── -->
<section class="section-pad" style="background:var(--primary);padding-bottom:0;">
  <div class="container">
    <div class="section-header">
      <p class="eyebrow" style="color:var(--gold);">Photo Gallery</p>
      <h2 style="color:#fff;">A Glimpse of Paradise</h2>
      <div class="divider"></div>
    </div>
  </div>
  <div class="d-flex flex-wrap" style="gap:4px;">
    <?php
      $gallery = [
        'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=600&q=80',
        'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=600&q=80',
        'https://images.unsplash.com/photo-1504279577054-acfeccf8fc52?w=600&q=80',
        'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=600&q=80',
        'https://images.unsplash.com/photo-1496417263034-38ec4f0b665a?w=600&q=80',
      ];
      foreach($gallery as $img):
    ?>
    <div style="flex:1;min-width:180px;height:220px;overflow:hidden;">
      <img src="<?=$img?>" alt="Hotel gallery" style="width:100%;height:100%;object-fit:cover;transition:transform .5s ease;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ── Awards ─────────────────────────────────────────────────────── -->
<section class="section-pad" style="background:var(--light);">
  <div class="container">
    <div class="section-header">
      <p class="eyebrow">Recognition</p>
      <h2>Awards &amp; Accolades</h2>
      <div class="divider"></div>
    </div>
    <div class="row g-3 justify-content-center text-center">
      <?php
        $awards = [
          ['fas fa-award','Forbes Travel Guide','5-Star Rating, 2020–2024'],
          ['fas fa-star','Condé Nast Traveler','Gold List Hotel, 2022'],
          ['fas fa-globe','World Travel Awards','Asia\'s Leading Resort, 2023'],
          ['fas fa-leaf','Green Globe Certified','Sustainable Tourism Leader'],
        ];
        foreach($awards as [$icon,$name,$desc]):
      ?>
      <div class="col-6 col-md-3">
        <div class="p-3 bg-white rounded shadow-sm h-100">
          <i class="<?=$icon?> fa-2x mb-3" style="color:var(--gold);"></i>
          <h6 style="color:var(--primary);"><?=$name?></h6>
          <small style="color:var(--gray);"><?=$desc?></small>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once 'app/views/layouts/footer.php'; ?>

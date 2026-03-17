<?php
session_start();
$pageTitle = "PawPal – Find Love in Every Paw";
$currentPage = "home";
include 'php/header.php';
?>

  <!-- Custom Cursor -->
  <div class="cursor-paw" id="cursorPaw">🐾</div>
  <div class="floating-paws" id="floatingPaws"></div>

  <!-- Hero Section -->
  <section class="hero" id="home">
    <div class="hero-content">
      <div class="hero-text">
        <div class="hero-badge">🐾 500+ Happy Homes</div>
        <h1 class="hero-title">Every Paw<br/><span class="highlight">Deserves a Home</span></h1>
        <p class="hero-sub">Connect with adorable pets waiting for their forever family. Adopt, love, and cherish.</p>
        <div class="hero-btns">
          <a href="pets.php" class="btn btn-primary"><i class="fas fa-heart"></i> Adopt Now</a>
          <a href="services.php" class="btn btn-outline"><i class="fas fa-paw"></i> Our Services</a>
        </div>
        <div class="hero-stats">
          <div class="stat"><span class="stat-num">320+</span><span class="stat-label">Pets Adopted</span></div>
          <div class="stat-divider"></div>
          <div class="stat"><span class="stat-num">150+</span><span class="stat-label">Happy Families</span></div>
          <div class="stat-divider"></div>
          <div class="stat"><span class="stat-num">50+</span><span class="stat-label">Partner Vets</span></div>
        </div>
      </div>
      <div class="hero-visual">
        <div class="hero-card-main">
          <div class="pet-hero-img">🐶</div>
          <div class="hero-pet-info">
            <strong>Bruno</strong>
            <span>Golden Retriever · 2 yrs</span>
          </div>
          <div class="hero-pet-tag">Available ✓</div>
        </div>
        <div class="hero-card-float float-1"><span>🐱</span><div><strong>Luna</strong><br/><small>Ready!</small></div></div>
        <div class="hero-card-float float-2"><span>🐰</span><div><strong>Coco</strong><br/><small>Playful!</small></div></div>
        <div class="hero-paw-ring"></div>
      </div>
    </div>
    <div class="hero-wave">
      <svg viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="#FFF8F0"/>
      </svg>
    </div>
  </section>

  <!-- Featured Pets Preview -->
  <section class="filter-section" id="pets" style="padding-top:100px;">
    <div class="container">
      <div class="section-header">
        <div class="section-tag">🐾 Find Your Friend</div>
        <h2>Pets Looking for <span class="highlight">Forever Homes</span></h2>
        <p>Each pet has a unique personality. Find your perfect match!</p>
      </div>

      <?php
      $featuredPets = [
        ['id'=>1,'name'=>'Bruno','breed'=>'Golden Retriever','age'=>'2 years','type'=>'dog',
   'img'=>'https://i.pinimg.com/736x/84/11/bf/8411bf45cd78b1ed043ecf1b861489d0.jpg',
   'emoji'=>'🐶','traits'=>['Loves fetch 🎾','Kid-friendly','Energetic'],'energy'=>5],
  ['id'=>2,'name'=>'Luna','breed'=>'Persian Cat','age'=>'1.5 years','type'=>'cat',
   'img'=>'https://i.pinimg.com/736x/c6/b3/9a/c6b39aa3eaf107578d3ec199809e5f15.jpg',
   'emoji'=>'🐱','traits'=>['Calm & gentle','Indoor lover','Affectionate'],'energy'=>2],
  ['id'=>3,'name'=>'Max','breed'=>'Labrador','age'=>'3 years','type'=>'dog',
   'img'=>'https://i.pinimg.com/1200x/b8/e9/34/b8e934a3b003a91c0149fefca0696c34.jpg',
   'emoji'=>'🐕','traits'=>['Super friendly','Loves water','Playful'],'energy'=>4],
  ['id'=>4,'name'=>'Coco','breed'=>'Holland Lop Bunny','age'=>'8 months','type'=>'rabbit',
   'img'=>'https://i.pinimg.com/736x/a3/53/80/a3538015363f98751c9c515c69bc6e63.jpg',
   'emoji'=>'🐰','traits'=>['Loves veggies 🥕','Very curious','Gentle'],'energy'=>3],
  ['id'=>5,'name'=>'Kiwi','breed'=>'African Grey Parrot','age'=>'2 years','type'=>'bird',
   'img'=>'https://i.pinimg.com/736x/16/07/58/160758bf910f66343031f2cf055bfc68.jpg',
   'emoji'=>'🦜','traits'=>['Talks & sings!','Very intelligent','Social'],'energy'=>4],
      ];
      ?>

      <div class="filter-tabs" id="homePetTabs">
        <button class="filter-tab active" data-filter="all">All Pets</button>
        <button class="filter-tab" data-filter="dog">🐶 Dogs</button>
        <button class="filter-tab" data-filter="cat">🐱 Cats</button>
        <button class="filter-tab" data-filter="rabbit">🐰 Rabbits</button>
        <button class="filter-tab" data-filter="bird">🦜 Birds</button>
      </div>

      <div class="pet-profile-grid" id="homePetGrid">
        <?php foreach($featuredPets as $i => $pet): ?>
        <a href="pet_bio.php?id=<?= $pet['id'] ?>"
           class="pet-profile-card"
           data-type="<?= $pet['type'] ?>"
           style="transition-delay:<?= $i * 0.08 ?>s; text-decoration:none;">

          <!-- Circular Profile Picture -->
          <div class="pet-avatar-wrap">
            <div class="pet-avatar-ring"></div>
            <img
              src="<?= htmlspecialchars($pet['img']) ?>"
              alt="<?= htmlspecialchars($pet['name']) ?>"
              class="pet-avatar"
              onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
            />
            <div class="pet-avatar-fallback"><?= $pet['emoji'] ?></div>
            <span class="pet-type-badge"><?= $pet['emoji'] ?></span>
          </div>

          <div class="pet-profile-name"><?= htmlspecialchars($pet['name']) ?></div>
          <div class="pet-profile-breed"><?= htmlspecialchars($pet['breed']) ?></div>
          <div class="pet-profile-age">🎂 <?= htmlspecialchars($pet['age']) ?></div>
          <div class="pet-profile-traits">
            <?php foreach(array_slice($pet['traits'],0,2) as $trait): ?>
              <span class="trait"><?= htmlspecialchars($trait) ?></span>
            <?php endforeach; ?>
          </div>
          <div class="pet-profile-cta">View Bio 🐾</div>

        </a>
        <?php endforeach; ?>
      </div>

      <div style="text-align:center; margin-top:48px;">
        <a href="pets.php" class="btn btn-primary">View All Pets 🐾</a>
      </div>
    </div>
  </section>

  <style>
  /* ── Circular pet profile cards (shared with pets.php style) ── */
  .pet-profile-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(185px,1fr));gap:28px;margin-top:12px}
  .pet-profile-card{background:white;border-radius:24px;padding:28px 18px 22px;text-align:center;box-shadow:0 6px 28px rgba(143,110,99,0.12);transition:all 0.35s cubic-bezier(0.4,0,0.2,1);cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:7px;position:relative;overflow:hidden;color:inherit}
  .pet-profile-card::before{content:'';position:absolute;bottom:0;left:0;right:0;height:4px;background:linear-gradient(90deg,var(--coral),var(--peach),var(--mint));transform:scaleX(0);transition:transform 0.35s ease;border-radius:0 0 24px 24px}
  .pet-profile-card:hover{transform:translateY(-12px) scale(1.03);box-shadow:0 24px 50px rgba(255,122,122,0.22)}
  .pet-profile-card:hover::before{transform:scaleX(1)}
  .pet-avatar-wrap{position:relative;width:112px;height:112px;margin-bottom:4px;flex-shrink:0}
  .pet-avatar-ring{position:absolute;inset:-3px;border-radius:50%;background:conic-gradient(var(--coral),var(--peach),var(--mint),var(--coral));z-index:0;animation:ringRotate 3s linear infinite}
  .pet-profile-card:hover .pet-avatar-ring{animation-duration:1s}
  @keyframes ringRotate{from{transform:rotate(0)}to{transform:rotate(360deg)}}
  .pet-avatar{position:absolute;inset:4px;width:calc(100% - 8px);height:calc(100% - 8px);border-radius:50%;object-fit:cover;z-index:1;border:3px solid white;background:var(--peach);transition:transform 0.3s ease}
  .pet-profile-card:hover .pet-avatar{transform:scale(1.06)}
  .pet-avatar-fallback{position:absolute;inset:4px;width:calc(100% - 8px);height:calc(100% - 8px);border-radius:50%;background:linear-gradient(135deg,var(--peach),#ffd0a0);z-index:1;border:3px solid white;font-size:46px;display:none;align-items:center;justify-content:center}
  .pet-type-badge{position:absolute;bottom:4px;right:4px;background:white;border-radius:50%;width:28px;height:28px;font-size:15px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 10px rgba(0,0,0,0.15);z-index:2}
  .pet-profile-name{font-family:'Baloo 2',cursive;font-size:18px;font-weight:800;color:var(--charcoal);margin-top:2px}
  .pet-profile-breed{font-size:12px;color:var(--gray);font-weight:600}
  .pet-profile-age{font-size:12px;color:var(--brown);font-weight:600}
  .pet-profile-traits{display:flex;flex-wrap:wrap;justify-content:center;gap:5px;margin-top:2px}
  .pet-profile-traits .trait{font-size:11px;padding:3px 9px}
  .pet-profile-cta{margin-top:10px;background:var(--coral);color:white;padding:8px 22px;border-radius:50px;font-family:'Baloo 2',cursive;font-weight:700;font-size:13px;transition:all 0.3s}
  .pet-profile-card:hover .pet-profile-cta{background:var(--coral-dark);transform:scale(1.07);box-shadow:0 4px 16px rgba(255,122,122,0.4)}
  .pet-profile-card.hidden{display:none}
  @media(max-width:600px){.pet-profile-grid{grid-template-columns:repeat(2,1fr);gap:16px}.pet-avatar-wrap{width:90px;height:90px}.pet-profile-name{font-size:15px}}
  </style>

  <script>
  // Force reveal pet cards immediately (fixes scroll-reveal opacity:0 issue)
  document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
      document.querySelectorAll('#homePetGrid .pet-profile-card').forEach(card => {
        card.classList.add('revealed');
      });
    }, 300);
  });

  // Filter tabs on homepage pet section
  document.querySelectorAll('#homePetTabs .filter-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      document.querySelectorAll('#homePetTabs .filter-tab').forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const filter = tab.dataset.filter;
      document.querySelectorAll('#homePetGrid .pet-profile-card').forEach(card => {
        if(filter === 'all' || card.dataset.type === filter) {
          card.classList.remove('hidden');
        } else {
          card.classList.add('hidden');
        }
      });
    });
  });
  </script>

  <!-- Services Section -->
  <section class="services-section" id="services">
    <div class="container">
      <div class="section-header">
        <div class="section-tag">✨ We've Got You Covered</div>
        <h2>Pet <span class="highlight">Services</span></h2>
        <p>Everything your furry friend needs, all in one place.</p>
      </div>
      <div class="services-grid">
        <?php
        $services = [
          ['icon'=>'✂️','name'=>'Grooming','desc'=>'Full grooming sessions including bath, trim, nail clipping & more.','items'=>['Bath & Dry','Haircut & Styling','Nail Trimming'],'featured'=>false],
          ['icon'=>'🩺','name'=>'Vet Checkup','desc'=>'Certified veterinarians for routine exams, vaccinations & treatments.','items'=>['Health Screening','Vaccinations','Dental Care'],'featured'=>true],
          ['icon'=>'🐕','name'=>'Pet Walking','desc'=>'Daily walks with certified and caring pet walkers.','items'=>['30 / 60 min walks','GPS Tracked','Post-walk report'],'featured'=>false],
          ['icon'=>'🏠','name'=>'Pet Boarding','desc'=>'Safe, comfortable boarding for when you travel.','items'=>['24/7 Supervision','Playtime Included','Daily Updates'],'featured'=>false],
        ];
        foreach($services as $svc):
        ?>
        <div class="service-card <?= $svc['featured'] ? 'featured' : '' ?>" data-tilt>
          <?php if($svc['featured']): ?><div class="service-badge">Popular</div><?php endif; ?>
          <div class="service-icon"><?= $svc['icon'] ?></div>
          <h3><?= htmlspecialchars($svc['name']) ?></h3>
          <p><?= htmlspecialchars($svc['desc']) ?></p>
          <ul class="service-list">
            <?php foreach($svc['items'] as $item): ?>
              <li><?= htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
          </ul>
          <a href="services.php" class="service-btn">Book Now</a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Success Stories -->
  <section class="stories-section" id="stories">
    <div class="container">
      <div class="section-header">
        <div class="section-tag">💛 Happy Tails</div>
        <h2>Adoption <span class="highlight">Success Stories</span></h2>
        <p>Real families, real love – hear from our community.</p>
      </div>
      <div class="stories-grid">
        <?php
        $stories = [
          ['emoji'=>'🐶','quote'=>'"Max changed our world"','text'=>'We adopted Max three months ago and he\'s the most joyful addition to our family. He\'s great with the kids!','author'=>'The Santos Family','pet'=>'Max the Labrador','avatar'=>'👨‍👩‍👧','featured'=>false],
          ['emoji'=>'🐱','quote'=>'"Luna is our sunshine"','text'=>'Luna was shy at first but now she rules the house! She curls up on my lap every evening. Couldn\'t imagine life without her.','author'=>'Maria C.','pet'=>'Luna the Persian','avatar'=>'👩','featured'=>true],
          ['emoji'=>'🐰','quote'=>'"Coco is pure love"','text'=>'Coco hops around the apartment all day. She\'s the happiest, most energetic bunny! PawPal made adoption so easy.','author'=>'Jake R.','pet'=>'Coco the Bunny','avatar'=>'👦','featured'=>false],
        ];
        foreach($stories as $story):
        ?>
        <div class="story-card <?= $story['featured'] ? 'featured-story' : '' ?>">
          <div class="story-pet-emoji"><?= $story['emoji'] ?></div>
          <div class="story-content">
            <h4><?= htmlspecialchars($story['quote']) ?></h4>
            <p><?= htmlspecialchars($story['text']) ?></p>
            <div class="story-author">
              <div class="author-avatar"><?= $story['avatar'] ?></div>
              <div><strong><?= htmlspecialchars($story['author']) ?></strong><br/><small>Adopted: <?= htmlspecialchars($story['pet']) ?></small></div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-box">
        <div class="cta-paws">🐾🐾🐾</div>
        <h2>Ready to Find Your Best Friend?</h2>
        <p>Join thousands of families who found their perfect pet through PawPal.</p>
        <div class="cta-btns">
          <a href="register.php" class="btn btn-white">Create Account</a>
          <a href="pets.php" class="btn btn-outline-white">Browse Pets</a>
        </div>
      </div>
    </div>
  </section>

<?php include 'php/footer.php'; ?>

<?php
session_start();

$pets = [
  ['id'=>1,'name'=>'Bruno','breed'=>'Golden Retriever','age'=>'2 years','type'=>'dog','emoji'=>'🐶','color'=>'#FF7A7A',
   'img'=>'https://images.dog.ceo/breeds/retriever-golden/n02099601_1094.jpg',
   'traits'=>['Loves fetch 🎾','Kid-friendly','Energetic'],'energy'=>5,
   'fav_toy'=>'Tennis ball 🎾','food'=>'Chicken & rice 🍚','habit'=>'Morning walks every day',
   'needs'=>['Active owner','House with yard','Daily exercise'],
   'story'=>'Bruno loves chasing balls in the park and cuddling on rainy days. He is great with kids and other dogs. He has a heart of gold and will be your most loyal companion forever. Bruno was rescued at 6 months and has been nothing but pure sunshine ever since. He is fully vaccinated and neutered.'],
  ['id'=>2,'name'=>'Luna','breed'=>'Persian Cat','age'=>'1.5 years','type'=>'cat','emoji'=>'🐱','color'=>'#a78bfa',
   'img'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/1/15/White_Persian_Cat.jpg/640px-White_Persian_Cat.jpg',
   'traits'=>['Calm & gentle','Indoor lover','Affectionate'],'energy'=>2,
   'fav_toy'=>'Feather wand 🪶','food'=>'Wet cat food 🐟','habit'=>'Naps by the window',
   'needs'=>['Quiet home','Indoor only','Gentle handling'],
   'story'=>'Luna chases butterflies and cuddles during rainy afternoons. A true lap cat with the softest purr. She loves quiet spaces and being close to her human. Luna was found as a stray but has blossomed into the most affectionate companion. She is spayed and up to date on all vaccines.'],
  ['id'=>3,'name'=>'Max','breed'=>'Labrador','age'=>'3 years','type'=>'dog','emoji'=>'🐕','color'=>'#f59e0b',
   'img'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/3/34/Labrador_on_Quantock_%282175262184%29.jpg/640px-Labrador_on_Quantock_%282175262184%29.jpg',
   'traits'=>['Super friendly','Loves water','Playful'],'energy'=>4,
   'fav_toy'=>'Rubber duck 🦆','food'=>'Dry kibble & veggies 🥦','habit'=>'Swimming whenever possible',
   'needs'=>['Active family','Near water or park','Lots of playtime'],
   'story'=>'Max is the friendliest dog you will ever meet. He loves swimming and will play fetch for hours. He gets along with everyone — dogs, cats, and kids alike. Max completed basic obedience training and knows sit, stay, come, and shake. He is neutered and fully vaccinated.'],
  ['id'=>4,'name'=>'Coco','breed'=>'Holland Lop Bunny','age'=>'8 months','type'=>'rabbit','emoji'=>'🐰','color'=>'#9FE3C3',
   'img'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/1/1f/Oryctolagus_cuniculus_Rcdo.jpg/640px-Oryctolagus_cuniculus_Rcdo.jpg',
   'traits'=>['Loves veggies 🥕','Very curious','Gentle'],'energy'=>3,
   'fav_toy'=>'Cardboard tunnel 📦','food'=>'Fresh hay & leafy greens 🥗','habit'=>'Exploring every corner',
   'needs'=>['Calm environment','Safe enclosed space','Patient owner'],
   'story'=>'Coco hops around exploring everything. She loves fresh veggies and being gently petted. She will thrive in a calm and loving home with gentle handling. Coco is litter-trained and loves stretching out in the afternoon sun. She has been health-checked by our vet partner.'],
  ['id'=>5,'name'=>'Kiwi','breed'=>'African Grey Parrot','age'=>'2 years','type'=>'bird','emoji'=>'🦜','color'=>'#6ee7b7',
   'img'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/4/46/African_Grey_Parrot_%28Psittacus_erithacus%29_-Mogo_Zoo.jpg/640px-African_Grey_Parrot_%28Psittacus_erithacus%29_-Mogo_Zoo.jpg',
   'traits'=>['Talks & sings!','Very intelligent','Social'],'energy'=>4,
   'fav_toy'=>'Hanging mirror 🪞','food'=>'Mixed seeds & fresh fruit 🍎','habit'=>'Singing in the morning',
   'needs'=>['Engaged owner','Spacious cage','Daily interaction'],
   'story'=>'Kiwi can mimic voices and even whistle tunes. She loves being the center of attention! She needs an engaged owner who will interact and play with her daily. Kiwi knows around 30 words and loves learning new ones. She has been wing-clipped for safety and is vet-checked.'],
  ['id'=>6,'name'=>'Mochi','breed'=>'Scottish Fold','age'=>'1 year','type'=>'cat','emoji'=>'😸','color'=>'#c084fc',
   'img'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/5/5d/EditedScottishfoldcat.jpg/640px-EditedScottishfoldcat.jpg',
   'traits'=>['Round & cute','Quiet & calm','Loves naps'],'energy'=>1,
   'fav_toy'=>'Soft plush ball 🧶','food'=>'Premium dry cat food 🐱','habit'=>'Sleeping 16 hours a day',
   'needs'=>['Quiet household','Cozy spots to sleep','Gentle owner'],
   'story'=>'Mochi is the calmest cat. She loves sunny windowsills, warm blankets, and gentle scratches behind the ears. Perfect for a relaxed home environment. Mochi does not mind being alone during the day and is perfect for working adults. She is spayed and fully vaccinated.'],
  ['id'=>7,'name'=>'Rocky','breed'=>'German Shepherd','age'=>'4 years','type'=>'dog','emoji'=>'🐺','color'=>'#64748b',
   'img'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/d/d0/German_Shepherd_-_DSC_0346_%2810096362833%29.jpg/640px-German_Shepherd_-_DSC_0346_%2810096362833%29.jpg',
   'traits'=>['Very loyal','Protective','Trained'],'energy'=>5,
   'fav_toy'=>'Rope tug toy 🪢','food'=>'High-protein dry food 🥩','habit'=>'Patrolling the yard',
   'needs'=>['Experienced owner','Large space','Mental stimulation'],
   'story'=>'Rocky is fully trained and fiercely loyal. He needs an experienced owner who appreciates his intelligence. He excels at learning commands and loves having a job to do. Rocky knows over 20 commands and has passed a Canine Good Citizen test. He is neutered and vaccinated.'],
  ['id'=>8,'name'=>'Peanut','breed'=>'Mini Rex Rabbit','age'=>'6 months','type'=>'rabbit','emoji'=>'🐇','color'=>'#fbbf24',
   'img'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/7/7e/Hase_Budapest_1.jpg/640px-Hase_Budapest_1.jpg',
   'traits'=>['Tiny & sweet','Loves to hop','Cuddly'],'energy'=>3,
   'fav_toy'=>'Chew sticks 🌿','food'=>'Timothy hay & pellets','habit'=>'Zooming around at dusk',
   'needs'=>['Safe indoor space','Gentle handling','Fresh veggies daily'],
   'story'=>'Peanut is tiny but full of energy! She zooms around and then curls up for long naps. She loves being held gently and enjoys fresh hay and leafy greens. Peanut is already litter-trained making her easy to care for. She is ideal for families wanting a small, low-maintenance pet.'],
  ['id'=>9,'name'=>'Goldie','breed'=>'Goldfish','age'=>'1 year','type'=>'fish','emoji'=>'🐟','color'=>'#fb923c',
   'img'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e7/Goldfish3.jpg/640px-Goldfish3.jpg',
   'traits'=>['Easy to care','Calming','Beautiful'],'energy'=>1,
   'fav_toy'=>'Aquarium pebbles 🪨','food'=>'Fish flakes & pellets','habit'=>'Gliding peacefully all day',
   'needs'=>['Clean tank','Regular feeding','Calm environment'],
   'story'=>'Goldie is perfect for first-time pet owners. Watching her swim is incredibly relaxing! She brings colour and calm into any room she is in. Goldie comes with a starter tank and feeding instructions. She is healthy and ready for her forever home.'],
  ['id'=>10,'name'=>'Bella','breed'=>'Beagle','age'=>'2 years','type'=>'dog','emoji'=>'🐶','color'=>'#f97316',
   'img'=>'https://upload.wikimedia.org/wikipedia/commons/thumb/5/5a/Beagle_puppy_Camelot.jpg/640px-Beagle_puppy_Camelot.jpg',
   'traits'=>['Sniff expert','Friendly','Curious'],'energy'=>4,
   'fav_toy'=>'Snuffle mat 👃','food'=>'Balanced dry kibble 🍖','habit'=>'Sniffing everything on walks',
   'needs'=>['Active owner','Leash walks daily','Patient family'],
   'story'=>'Bella has the best nose in town. She loves exploring on walks and playing with everyone she meets. She is full of joy and makes every day an adventure. Bella is trained on leash and loves puzzle toys. She is spayed, vaccinated, and microchipped.'],
];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pet = null;
foreach($pets as $p){ if($p['id']===$id){ $pet=$p; break; } }
if(!$pet){ header("Location: pets.php"); exit; }

$allIds = array_column($pets,'id');
$ci = array_search($id, $allIds);
$prevPet = $ci > 0 ? $pets[$ci-1] : null;
$nextPet = $ci < count($pets)-1 ? $pets[$ci+1] : null;

$energyLabels = [1=>'Very Low 😴',2=>'Low 🌿',3=>'Moderate 🚶',4=>'High 🏃',5=>'Very High 🔥'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title><?= htmlspecialchars($pet['name']) ?> – PawPal Bio</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
:root{--coral:#FF7A7A;--coral-dark:#e85f5f;--peach:#FFD6A5;--brown:#8D6E63;--cream:#FFF8F0;--mint:#9FE3C3;--mint-dark:#6ecba6;--charcoal:#2F2F2F;--gray:#7a7a7a;--light-gray:#f0e8df;--shadow:0 8px 32px rgba(143,110,99,0.15);--shadow-hover:0 16px 48px rgba(143,110,99,0.25);--transition:all 0.3s cubic-bezier(0.4,0,0.2,1);--pet-color:<?= $pet['color'] ?>}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Nunito',sans-serif;background:var(--cream);color:var(--charcoal);cursor:none;overflow-x:hidden}
.cursor-paw{position:fixed;font-size:20px;pointer-events:none;z-index:9999;transform:translate(-50%,-50%);user-select:none}
.floating-paws{position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden}
.floating-paws span{position:absolute;font-size:24px;opacity:0.07;animation:floatPaw linear infinite}
@keyframes floatPaw{0%{transform:translateY(100vh) rotate(0);opacity:0}10%{opacity:0.07}90%{opacity:0.07}100%{transform:translateY(-100px) rotate(360deg);opacity:0}}
.page-loader{position:fixed;inset:0;background:var(--cream);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:10000;transition:opacity 0.5s,visibility 0.5s}
.page-loader.hidden{opacity:0;visibility:hidden}
.loader-paw{font-size:60px;animation:loaderBounce 0.8s ease-in-out infinite alternate}
@keyframes loaderBounce{from{transform:translateY(0) scale(1)}to{transform:translateY(-20px) scale(1.2)}}
.page-loader p{margin-top:16px;font-family:'Baloo 2',cursive;font-size:18px;color:var(--brown);font-weight:600}
.click-paw{position:fixed;pointer-events:none;font-size:22px;z-index:9998;animation:cpAnim 0.8s ease forwards}
@keyframes cpAnim{0%{opacity:1;transform:translate(-50%,-50%) scale(0.5)}50%{opacity:1;transform:translate(-50%,-50%) scale(1.3)}100%{opacity:0;transform:translate(-50%,-170%) scale(0.8)}}
.container{max-width:1200px;margin:0 auto;padding:0 24px}
.highlight{color:var(--coral)}
.section-tag{display:inline-block;background:var(--peach);color:var(--brown);padding:6px 18px;border-radius:50px;font-size:13px;font-weight:700;letter-spacing:0.5px;margin-bottom:14px;text-transform:uppercase}
.trait{background:var(--light-gray);color:var(--brown);padding:4px 10px;border-radius:50px;font-size:12px;font-weight:600}
/* NAVBAR */
.navbar{position:fixed;top:0;left:0;right:0;z-index:1000;padding:10px 0;background:rgba(255,248,240,0.95);backdrop-filter:blur(16px);box-shadow:0 4px 24px rgba(143,110,99,0.12)}
.nav-container{max-width:1200px;margin:0 auto;padding:0 24px;display:flex;align-items:center;justify-content:space-between}
.nav-logo{display:flex;align-items:center;gap:8px;text-decoration:none}
.logo-icon{font-size:28px}
.logo-text{font-family:'Baloo 2',cursive;font-size:24px;font-weight:800;color:var(--coral)}
.nav-links{list-style:none;display:flex;align-items:center;gap:8px}
.nav-link{text-decoration:none;color:var(--charcoal);font-weight:600;font-size:15px;padding:8px 14px;border-radius:50px;transition:var(--transition)}
.nav-link:hover,.nav-link.active{background:var(--peach);color:var(--brown)}
.nav-btn{text-decoration:none;color:var(--charcoal);font-weight:700;font-size:14px;padding:9px 20px;border-radius:50px;border:2px solid var(--charcoal);transition:var(--transition)}
.nav-btn:hover{background:var(--charcoal);color:white}
.nav-btn-fill{background:var(--coral);color:white!important;border-color:var(--coral)}
.nav-btn-fill:hover{background:var(--coral-dark)}
.hamburger{display:none;flex-direction:column;gap:5px;background:none;border:none;cursor:pointer;padding:4px}
.hamburger span{width:24px;height:2px;background:var(--charcoal);border-radius:2px;display:block;transition:var(--transition)}
@media(max-width:768px){.nav-links{display:none;position:absolute;top:60px;left:0;right:0;flex-direction:column;background:white;padding:20px;box-shadow:var(--shadow);gap:4px}.nav-links.open{display:flex}.hamburger{display:flex}}
/* BIO HERO */
.bio-hero{background:linear-gradient(135deg,#ffe8d6 0%,#FFD6A5 60%,#ffd0b0 100%);padding:100px 0 0;position:relative;overflow:hidden}
.bio-hero::before{content:'';position:absolute;top:-80px;right:-80px;width:400px;height:400px;background:radial-gradient(circle,var(--pet-color)33 0%,transparent 70%);border-radius:50%}
.bio-back{display:inline-flex;align-items:center;gap:8px;color:var(--brown);text-decoration:none;font-weight:700;font-size:14px;margin-bottom:32px;padding:10px 20px;background:rgba(255,255,255,0.7);border-radius:50px;transition:var(--transition);backdrop-filter:blur(8px)}
.bio-back:hover{background:white;color:var(--coral);transform:translateX(-4px)}
.bio-header{display:flex;align-items:flex-end;gap:40px;padding-bottom:0}
.bio-avatar-wrap{position:relative;flex-shrink:0;width:180px;height:180px}
.bio-avatar-ring{position:absolute;inset:-5px;border-radius:50%;background:conic-gradient(var(--pet-color),var(--peach),var(--mint),var(--pet-color));animation:ringRotate 4s linear infinite}
@keyframes ringRotate{from{transform:rotate(0)}to{transform:rotate(360deg)}}
.bio-avatar{position:absolute;inset:6px;width:calc(100% - 12px);height:calc(100% - 12px);border-radius:50%;object-fit:cover;border:4px solid white;background:var(--peach);z-index:1}
.bio-avatar-fallback{position:absolute;inset:6px;width:calc(100% - 12px);height:calc(100% - 12px);border-radius:50%;background:linear-gradient(135deg,var(--peach),#ffd0a0);border:4px solid white;z-index:1;font-size:72px;display:none;align-items:center;justify-content:center}
.bio-intro{padding-bottom:28px}
.bio-intro h1{font-family:'Baloo 2',cursive;font-size:clamp(32px,4vw,52px);font-weight:800;color:var(--charcoal);margin-bottom:6px;line-height:1.1}
.bio-intro .breed-line{font-size:17px;color:var(--brown);font-weight:600;margin-bottom:14px}
.bio-intro .traits-row{display:flex;flex-wrap:wrap;gap:8px}
.bio-wave svg{display:block;width:100%}
/* BIO BODY */
.bio-body{padding:60px 0 80px;background:var(--cream)}
.bio-grid{display:grid;grid-template-columns:2fr 1fr;gap:32px}
.bio-card{background:white;border-radius:24px;padding:32px;box-shadow:var(--shadow)}
.bio-card h3{font-family:'Baloo 2',cursive;font-size:20px;font-weight:800;color:var(--charcoal);margin-bottom:16px;display:flex;align-items:center;gap:8px}
.bio-story{font-size:15px;color:var(--gray);line-height:1.85}
.bio-energy-label{font-weight:700;font-size:13px;color:var(--charcoal);margin-bottom:8px}
.bio-energy-bar{display:flex;gap:6px;margin-bottom:20px}
.bio-energy-dot{width:14px;height:14px;border-radius:50%;background:var(--light-gray)}
.bio-energy-dot.filled{background:var(--mint-dark)}
.bio-info-tile{background:var(--cream);border-radius:14px;padding:16px 18px;margin-bottom:12px;display:flex;align-items:center;gap:14px}
.bio-tile-icon{font-size:28px;flex-shrink:0}
.bio-tile-label{font-size:11px;font-weight:700;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px}
.bio-tile-val{font-size:14px;font-weight:700;color:var(--charcoal)}
.bio-needs{list-style:none}
.bio-needs li{padding:9px 0;border-bottom:1px solid var(--light-gray);font-size:14px;color:var(--charcoal);font-weight:600;display:flex;align-items:center;gap:10px}
.bio-needs li::before{content:'🐾';font-size:13px}
.bio-needs li:last-child{border-bottom:none}
.bio-adopt-box{background:linear-gradient(135deg,var(--coral),#ff9b6b);border-radius:24px;padding:32px;text-align:center;color:white;box-shadow:0 12px 36px rgba(255,122,122,0.35);margin-top:32px}
.bio-adopt-box h3{font-family:'Baloo 2',cursive;font-size:22px;font-weight:800;margin-bottom:10px}
.bio-adopt-box p{font-size:14px;opacity:0.9;margin-bottom:20px}
.bio-adopt-btn{display:inline-flex;align-items:center;gap:8px;background:white;color:var(--coral);padding:13px 30px;border-radius:50px;font-family:'Baloo 2',cursive;font-weight:800;font-size:16px;text-decoration:none;transition:all 0.3s;box-shadow:0 4px 16px rgba(0,0,0,0.1)}
.bio-adopt-btn:hover{transform:scale(1.05);box-shadow:0 8px 24px rgba(0,0,0,0.15)}
.bio-nav{display:flex;justify-content:space-between;gap:16px;margin-top:40px}
.bio-nav-card{flex:1;background:white;border-radius:18px;padding:16px 20px;display:flex;align-items:center;gap:14px;text-decoration:none;color:inherit;box-shadow:var(--shadow);transition:all 0.3s;max-width:48%}
.bio-nav-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-hover)}
.bio-nav-card.next-card{flex-direction:row-reverse;text-align:right;margin-left:auto}
.bio-nav-avatar{width:52px;height:52px;border-radius:50%;object-fit:cover;border:3px solid var(--peach);flex-shrink:0;background:var(--peach)}
.bio-nav-emoji{width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,var(--peach),#ffd0a0);display:flex;align-items:center;justify-content:center;font-size:26px;border:3px solid var(--peach);flex-shrink:0}
.bio-nav-label{font-size:11px;color:var(--gray);font-weight:700;text-transform:uppercase;letter-spacing:0.5px}
.bio-nav-name{font-family:'Baloo 2',cursive;font-size:16px;font-weight:800;color:var(--charcoal)}
/* FOOTER */
.footer{background:var(--charcoal);color:rgba(255,255,255,0.8);padding:40px 0 24px;margin-top:0}
.footer-inner{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:20px;margin-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.1);padding-bottom:20px}
.footer-logo-text{font-family:'Baloo 2',cursive;font-size:24px;font-weight:800;color:var(--coral)}
.footer-links{display:flex;gap:20px;flex-wrap:wrap}
.footer-links a{color:rgba(255,255,255,0.65);text-decoration:none;font-size:14px;transition:var(--transition)}
.footer-links a:hover{color:var(--coral)}
.footer-bottom{text-align:center;font-size:14px;opacity:0.5;padding-top:16px}
@media(max-width:768px){.bio-header{flex-direction:column;align-items:center;text-align:center;gap:20px}.bio-intro .traits-row{justify-content:center}.bio-grid{grid-template-columns:1fr}.bio-intro h1{font-size:32px}.bio-avatar-wrap{width:140px;height:140px}.bio-nav-card{padding:12px 14px}}
</style>
</head>
<body>

<div class="cursor-paw" id="cursorPaw">🐾</div>
<div class="floating-paws" id="floatingPaws"></div>
<div class="page-loader" id="pageLoader"><div class="loader-paw">🐾</div><p>Loading PawPal...</p></div>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
  <div class="nav-container">
    <a href="index.php" class="nav-logo">
      <span class="logo-icon">🐾</span>
      <span class="logo-text">PawPal</span>
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="index.php" class="nav-link">Home</a></li>
      <li><a href="pets.php" class="nav-link active">Adopt</a></li>
      <li><a href="services.php" class="nav-link">Services</a></li>
      <?php if(isset($_SESSION['user'])): ?>
        <li><a href="php/logout.php" class="nav-btn">Logout</a></li>
        <li><span class="nav-btn nav-btn-fill">Hi, <?= htmlspecialchars($_SESSION['user']['fname']) ?>! 🐾</span></li>
      <?php else: ?>
        <li><a href="login.php" class="nav-btn">Login</a></li>
        <li><a href="register.php" class="nav-btn nav-btn-fill">Sign Up</a></li>
      <?php endif; ?>
    </ul>
    <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
  </div>
</nav>

<!-- BIO HERO -->
<div class="bio-hero">
  <div class="container">
    <a href="pets.php" class="bio-back">← Back to All Pets</a>
    <div class="bio-header">
      <div class="bio-avatar-wrap">
        <div class="bio-avatar-ring"></div>
        <img
          src="<?= htmlspecialchars($pet['img']) ?>"
          alt="<?= htmlspecialchars($pet['name']) ?>"
          class="bio-avatar"
          onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
        />
        <div class="bio-avatar-fallback"><?= $pet['emoji'] ?></div>
      </div>
      <div class="bio-intro">
        <div class="section-tag"><?= ucfirst($pet['type']) ?> · Available for Adoption ✓</div>
        <h1><?= htmlspecialchars($pet['name']) ?> <?= $pet['emoji'] ?></h1>
        <div class="breed-line"><?= htmlspecialchars($pet['breed']) ?> &nbsp;·&nbsp; <?= htmlspecialchars($pet['age']) ?></div>
        <div class="traits-row">
          <?php foreach($pet['traits'] as $t): ?>
            <span class="trait"><?= htmlspecialchars($t) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <div class="bio-wave">
    <svg viewBox="0 0 1440 70" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,35 C360,70 1080,0 1440,35 L1440,70 L0,70 Z" fill="#FFF8F0"/>
    </svg>
  </div>
</div>

<!-- BIO BODY -->
<div class="bio-body">
  <div class="container">
    <div class="bio-grid">

      <!-- Left -->
      <div>
        <div class="bio-card" style="margin-bottom:24px;">
          <h3>📖 <?= htmlspecialchars($pet['name']) ?>'s Story</h3>
          <p class="bio-story"><?= nl2br(htmlspecialchars($pet['story'])) ?></p>
        </div>
        <div class="bio-card">
          <h3>⚡ Energy Level</h3>
          <div class="bio-energy-label"><?= $energyLabels[$pet['energy']] ?? 'Moderate' ?></div>
          <div class="bio-energy-bar">
            <?php for($d=1;$d<=5;$d++): ?>
              <span class="bio-energy-dot <?= $d<=$pet['energy']?'filled':'' ?>"></span>
            <?php endfor; ?>
          </div>
          <h3 style="margin-top:8px;">🏡 Needs</h3>
          <ul class="bio-needs">
            <?php foreach($pet['needs'] as $need): ?>
              <li><?= htmlspecialchars($need) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <!-- Right -->
      <div>
        <div class="bio-card">
          <h3>🐾 Quick Info</h3>
          <div class="bio-info-tile"><div class="bio-tile-icon">🎂</div><div><div class="bio-tile-label">Age</div><div class="bio-tile-val"><?= htmlspecialchars($pet['age']) ?></div></div></div>
          <div class="bio-info-tile"><div class="bio-tile-icon">🐾</div><div><div class="bio-tile-label">Breed</div><div class="bio-tile-val"><?= htmlspecialchars($pet['breed']) ?></div></div></div>
          <div class="bio-info-tile"><div class="bio-tile-icon">🎮</div><div><div class="bio-tile-label">Favourite Toy</div><div class="bio-tile-val"><?= htmlspecialchars($pet['fav_toy']) ?></div></div></div>
          <div class="bio-info-tile"><div class="bio-tile-icon">🍽️</div><div><div class="bio-tile-label">Food Preference</div><div class="bio-tile-val"><?= htmlspecialchars($pet['food']) ?></div></div></div>
          <div class="bio-info-tile" style="margin-bottom:0;"><div class="bio-tile-icon">☀️</div><div><div class="bio-tile-label">Daily Habit</div><div class="bio-tile-val"><?= htmlspecialchars($pet['habit']) ?></div></div></div>
        </div>

        <div class="bio-adopt-box">
          <div style="font-size:48px;margin-bottom:10px;"><?= $pet['emoji'] ?></div>
          <h3>Give <?= htmlspecialchars($pet['name']) ?> a Home!</h3>
          <p>Fill out a short application and our team will reach out within 24 hours.</p>
          <a href="adoption.php?pet=<?= urlencode($pet['name'].' ('.$pet['breed'].')') ?>" class="bio-adopt-btn">
            ❤️ Adopt <?= htmlspecialchars($pet['name']) ?>
          </a>
        </div>
      </div>

    </div>

    <!-- Prev / Next -->
    <div class="bio-nav">
      <?php if($prevPet): ?>
      <a href="pet_bio.php?id=<?= $prevPet['id'] ?>" class="bio-nav-card">
        <img src="<?= htmlspecialchars($prevPet['img']) ?>" class="bio-nav-avatar"
             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
        <div class="bio-nav-emoji" style="display:none;"><?= $prevPet['emoji'] ?></div>
        <div><div class="bio-nav-label">← Previous</div><div class="bio-nav-name"><?= htmlspecialchars($prevPet['name']) ?></div></div>
      </a>
      <?php else: ?><div></div><?php endif; ?>

      <?php if($nextPet): ?>
      <a href="pet_bio.php?id=<?= $nextPet['id'] ?>" class="bio-nav-card next-card">
        <img src="<?= htmlspecialchars($nextPet['img']) ?>" class="bio-nav-avatar"
             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
        <div class="bio-nav-emoji" style="display:none;"><?= $nextPet['emoji'] ?></div>
        <div><div class="bio-nav-label">Next →</div><div class="bio-nav-name"><?= htmlspecialchars($nextPet['name']) ?></div></div>
      </a>
      <?php endif; ?>
    </div>

  </div>
</div>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="footer-inner">
      <div class="footer-logo-text">🐾 PawPal</div>
      <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="pets.php">Adopt</a>
        <a href="services.php">Services</a>
        <a href="login.php">Login</a>
        <a href="register.php">Sign Up</a>
      </div>
    </div>
    <div class="footer-bottom">© <?= date('Y') ?> PawPal. Made with ❤️ for every paw.</div>
  </div>
</footer>

<script>
window.addEventListener('load',()=>setTimeout(()=>document.getElementById('pageLoader').classList.add('hidden'),900));
const cur=document.getElementById('cursorPaw');
document.addEventListener('mousemove',e=>{cur.style.left=e.clientX+'px';cur.style.top=e.clientY+'px';});
document.addEventListener('click',e=>{const p=document.createElement('div');p.className='click-paw';p.textContent='🐾';p.style.left=e.clientX+'px';p.style.top=e.clientY+'px';document.body.appendChild(p);setTimeout(()=>p.remove(),800);});
const fp=document.getElementById('floatingPaws');
for(let i=0;i<12;i++){const p=document.createElement('span');p.textContent='🐾';p.style.left=Math.random()*100+'%';p.style.animationDuration=(8+Math.random()*14)+'s';p.style.animationDelay=(Math.random()*10)+'s';p.style.fontSize=(14+Math.random()*14)+'px';fp.appendChild(p);}
document.getElementById('hamburger').addEventListener('click',()=>document.getElementById('navLinks').classList.toggle('open'));
</script>
</body>
</html>

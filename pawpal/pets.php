<?php
session_start();

$pets = [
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
  ['id'=>6,'name'=>'Mochi','breed'=>'Scottish Fold','age'=>'1 year','type'=>'cat',
   'img'=>'https://i.pinimg.com/1200x/f7/b4/11/f7b4111ad29670e4a17b858933a94890.jpg',
   'emoji'=>'😸','traits'=>['Round & cute','Quiet & calm','Loves naps'],'energy'=>1],
  ['id'=>7,'name'=>'Rocky','breed'=>'German Shepherd','age'=>'4 years','type'=>'dog',
   'img'=>'https://i.pinimg.com/736x/60/a6/f8/60a6f81a7dbde47a6e1c490fd3cccd9f.jpg',
   'emoji'=>'🐺','traits'=>['Very loyal','Protective','Trained'],'energy'=>5],
  ['id'=>8,'name'=>'Peanut','breed'=>'Mini Rex Rabbit','age'=>'6 months','type'=>'rabbit',
   'img'=>'https://i.pinimg.com/736x/04/71/e7/0471e75f0b80d2e7b5af88d2cdb797f4.jpg',
   'emoji'=>'🐇','traits'=>['Tiny & sweet','Loves to hop','Cuddly'],'energy'=>3],
  ['id'=>9,'name'=>'Goldie','breed'=>'Goldfish','age'=>'1 year','type'=>'fish',
   'img'=>'https://i.pinimg.com/1200x/88/39/fc/8839fc6e5fe7ba66fe4f8fdb256edc29.jpg',
   'emoji'=>'🐟','traits'=>['Easy to care','Calming','Beautiful'],'energy'=>1],
  ['id'=>10,'name'=>'Bella','breed'=>'Beagle','age'=>'2 years','type'=>'dog',
   'img'=>'https://i.pinimg.com/736x/98/52/ee/9852eeeadab8fe99552ec3e32fd172ab.jpg',
   'emoji'=>'🐶','traits'=>['Sniff expert','Friendly','Curious'],'energy'=>4],
];

$filterType = isset($_GET['type']) ? $_GET['type'] : 'all';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Adopt a Pet – PawPal</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
:root{--coral:#FF7A7A;--coral-dark:#e85f5f;--peach:#FFD6A5;--brown:#8D6E63;--cream:#FFF8F0;--mint:#9FE3C3;--mint-dark:#6ecba6;--charcoal:#2F2F2F;--gray:#7a7a7a;--light-gray:#f0e8df;--shadow:0 8px 32px rgba(143,110,99,0.15);--shadow-hover:0 16px 48px rgba(143,110,99,0.25);--radius:20px;--transition:all 0.3s cubic-bezier(0.4,0,0.2,1)}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Nunito',sans-serif;background:var(--cream);color:var(--charcoal);cursor:none;overflow-x:hidden}
.cursor-paw{position:fixed;font-size:20px;pointer-events:none;z-index:9999;transform:translate(-50%,-50%);transition:transform 0.1s ease;user-select:none}
.floating-paws{position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden}
.floating-paws span{position:absolute;font-size:24px;opacity:0.07;animation:floatPaw linear infinite}
@keyframes floatPaw{0%{transform:translateY(100vh) rotate(0);opacity:0}10%{opacity:0.07}90%{opacity:0.07}100%{transform:translateY(-100px) rotate(360deg);opacity:0}}
.page-loader{position:fixed;inset:0;background:var(--cream);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:10000;transition:opacity 0.5s,visibility 0.5s}
.page-loader.hidden{opacity:0;visibility:hidden}
.loader-paw{font-size:60px;animation:loaderBounce 0.8s ease-in-out infinite alternate}
@keyframes loaderBounce{from{transform:translateY(0) scale(1)}to{transform:translateY(-20px) scale(1.2)}}
.page-loader p{margin-top:16px;font-family:'Baloo 2',cursive;font-size:18px;color:var(--brown);font-weight:600}
.container{max-width:1200px;margin:0 auto;padding:0 24px}
.highlight{color:var(--coral)}
.section-tag{display:inline-block;background:var(--peach);color:var(--brown);padding:6px 18px;border-radius:50px;font-size:13px;font-weight:700;letter-spacing:0.5px;margin-bottom:14px;text-transform:uppercase}
.trait{background:var(--light-gray);color:var(--brown);padding:4px 10px;border-radius:50px;font-size:12px;font-weight:600}
.click-paw{position:fixed;pointer-events:none;font-size:22px;z-index:9998;animation:clickPawAnim 0.8s ease forwards}
@keyframes clickPawAnim{0%{opacity:1;transform:translate(-50%,-50%) scale(0.5)}50%{opacity:1;transform:translate(-50%,-50%) scale(1.3)}100%{opacity:0;transform:translate(-50%,-170%) scale(0.8)}}
.scroll-reveal{opacity:0;transform:translateY(40px);transition:opacity 0.7s ease,transform 0.7s ease}
.scroll-reveal.revealed{opacity:1;transform:translateY(0)}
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
.nav-btn-fill:hover{background:var(--coral-dark);border-color:var(--coral-dark)}
.hamburger{display:none;flex-direction:column;gap:5px;background:none;border:none;cursor:pointer;padding:4px}
.hamburger span{width:24px;height:2px;background:var(--charcoal);border-radius:2px;transition:var(--transition);display:block}
@media(max-width:768px){.nav-links{display:none;position:absolute;top:60px;left:0;right:0;flex-direction:column;background:white;padding:20px;box-shadow:var(--shadow);gap:4px}.nav-links.open{display:flex}.hamburger{display:flex}}
/* FILTER TABS */
.filter-tabs{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-bottom:48px}
.filter-tab{padding:10px 24px;border-radius:50px;border:2px solid var(--light-gray);background:white;font-family:'Nunito',sans-serif;font-weight:700;font-size:14px;color:var(--gray);cursor:pointer;transition:var(--transition);text-decoration:none;display:inline-block}
.filter-tab:hover,.filter-tab.active{background:var(--coral);border-color:var(--coral);color:white;transform:translateY(-2px);box-shadow:0 4px 16px rgba(255,122,122,0.35)}
/* PET PROFILE GRID */
.pet-profile-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(185px,1fr));gap:28px;margin-top:12px}
.pet-profile-card{background:white;border-radius:24px;padding:28px 18px 22px;text-align:center;box-shadow:var(--shadow);transition:all 0.35s cubic-bezier(0.4,0,0.2,1);cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:7px;position:relative;overflow:hidden;color:inherit}
.pet-profile-card::before{content:'';position:absolute;bottom:0;left:0;right:0;height:4px;background:linear-gradient(90deg,var(--coral),var(--peach),var(--mint));transform:scaleX(0);transition:transform 0.35s ease;border-radius:0 0 24px 24px}
.pet-profile-card:hover{transform:translateY(-12px) scale(1.03);box-shadow:0 24px 50px rgba(255,122,122,0.22)}
.pet-profile-card:hover::before{transform:scaleX(1)}
/* CIRCULAR AVATAR */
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
/* FOOTER */
.footer{background:var(--charcoal);color:rgba(255,255,255,0.8);padding:40px 0 24px;margin-top:60px}
.footer-bottom{text-align:center;font-size:14px;opacity:0.5;padding-top:16px}
.footer-inner{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:20px;margin-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.1);padding-bottom:20px}
.footer-logo-text{font-family:'Baloo 2',cursive;font-size:24px;font-weight:800;color:var(--coral)}
.footer-links{display:flex;gap:20px;flex-wrap:wrap}
.footer-links a{color:rgba(255,255,255,0.65);text-decoration:none;font-size:14px;transition:var(--transition)}
.footer-links a:hover{color:var(--coral)}
.toast{position:fixed;bottom:30px;right:30px;background:var(--charcoal);color:white;padding:16px 24px;border-radius:14px;font-weight:600;font-size:14px;z-index:99999;transform:translateY(100px);opacity:0;transition:var(--transition);display:flex;align-items:center;gap:10px;box-shadow:0 8px 24px rgba(0,0,0,0.2)}
.toast.show{transform:translateY(0);opacity:1}
.toast.success{background:var(--mint-dark)}
@media(max-width:600px){.pet-profile-grid{grid-template-columns:repeat(2,1fr);gap:16px}.pet-avatar-wrap{width:90px;height:90px}.pet-profile-name{font-size:15px}}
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

<!-- BANNER -->
<div style="background:linear-gradient(135deg,#ffe8d6,#FFD6A5);padding:110px 0 60px;text-align:center;">
  <div class="container">
    <div class="section-tag">🐾 Find Your Friend</div>
    <h1 style="font-family:'Baloo 2',cursive;font-size:clamp(32px,5vw,52px);font-weight:800;color:var(--charcoal);margin:12px 0 16px;">
      Pets Looking for <span class="highlight">Forever Homes</span>
    </h1>
    <p style="color:var(--brown);font-size:17px;max-width:500px;margin:0 auto;">
      <?= count($pets) ?> wonderful pets waiting for a loving family just like yours!
    </p>
  </div>
</div>

<!-- PETS -->
<section style="padding:60px 0 80px;background:var(--cream);">
  <div class="container">
    <!-- Filter Tabs -->
    <div class="filter-tabs">
      <?php
      $types = ['all'=>'All Pets','dog'=>'🐶 Dogs','cat'=>'🐱 Cats','rabbit'=>'🐰 Rabbits','bird'=>'🦜 Birds','fish'=>'🐟 Fish'];
      foreach($types as $val => $label):
      ?>
        <a href="pets.php?type=<?= $val ?>"
           class="filter-tab <?= $filterType===$val?'active':'' ?>">
          <?= $label ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Pet Profile Grid -->
    <div class="pet-profile-grid">
      <?php
      $shown = 0;
      foreach($pets as $pet):
        if($filterType!=='all' && $pet['type']!==$filterType) continue;
        $shown++;
      ?>
      <a href="pet_bio.php?id=<?= $pet['id'] ?>"
         class="pet-profile-card scroll-reveal"
         style="transition-delay:<?= ($shown-1)*0.07 ?>s;">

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

        <!-- Name & info below -->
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

      <?php if($shown===0): ?>
        <div style="grid-column:1/-1;text-align:center;padding:60px 0;color:var(--gray);">
          <div style="font-size:64px;margin-bottom:16px;">🔍</div>
          <h3 style="font-family:'Baloo 2',cursive;font-size:24px;margin-bottom:8px;">No pets found</h3>
          <p>Try a different filter above!</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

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
// Loader
window.addEventListener('load',()=>setTimeout(()=>document.getElementById('pageLoader').classList.add('hidden'),900));
// Cursor
const cur=document.getElementById('cursorPaw');
document.addEventListener('mousemove',e=>{cur.style.left=e.clientX+'px';cur.style.top=e.clientY+'px';});
document.addEventListener('click',e=>{const p=document.createElement('div');p.className='click-paw';p.textContent='🐾';p.style.left=e.clientX+'px';p.style.top=e.clientY+'px';document.body.appendChild(p);setTimeout(()=>p.remove(),800);});
// Floating paws
const fp=document.getElementById('floatingPaws');
for(let i=0;i<12;i++){const p=document.createElement('span');p.textContent='🐾';p.style.left=Math.random()*100+'%';p.style.animationDuration=(8+Math.random()*14)+'s';p.style.animationDelay=(Math.random()*10)+'s';p.style.fontSize=(14+Math.random()*14)+'px';fp.appendChild(p);}
// Hamburger
document.getElementById('hamburger').addEventListener('click',()=>document.getElementById('navLinks').classList.toggle('open'));
// Scroll reveal
const obs=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('revealed');obs.unobserve(e.target);}}),{threshold:0.08});
document.querySelectorAll('.scroll-reveal').forEach(el=>obs.observe(el));
// Toast
function showToast(msg,type=''){let t=document.querySelector('.toast');if(!t){t=document.createElement('div');t.className='toast';document.body.appendChild(t);}t.className='toast '+(type||'');t.innerHTML=(type==='success'?'✅':'🐾')+' '+msg;t.classList.add('show');setTimeout(()=>t.classList.remove('show'),3000);}
</script>
</body>
</html>

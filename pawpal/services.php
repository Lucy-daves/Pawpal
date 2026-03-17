<?php
session_start();
$pageTitle = "Pet Services – PawPal";
$currentPage = "services";

$bookingSuccess = '';
$bookingError   = '';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_service'])) {
  $ownerName   = trim($_POST['owner_name'] ?? '');
  $ownerPhone  = trim($_POST['owner_phone'] ?? '');
  $petName     = trim($_POST['pet_name'] ?? '');
  $serviceType = trim($_POST['service_type'] ?? '');
  $petType     = trim($_POST['pet_type'] ?? '');
  $bookDate    = trim($_POST['book_date'] ?? '');
  $bookTime    = trim($_POST['book_time'] ?? '');

  if(!$ownerName || !$ownerPhone || !$petName || !$serviceType || !$bookDate || !$bookTime) {
    $bookingError = "Please fill in all required fields.";
  } elseif(strtotime($bookDate) < strtotime('today')) {
    $bookingError = "Please choose a future date.";
  } else {
    // -----------------------------------------------
    // TODO: Save booking to database
    // Example:
    //   include 'php/db.php';
    //   $stmt = $pdo->prepare("INSERT INTO bookings (owner_name,owner_phone,pet_name,service_type,pet_type,book_date,book_time) VALUES (?,?,?,?,?,?,?)");
    //   $stmt->execute([$ownerName,$ownerPhone,$petName,$serviceType,$petType,$bookDate,$bookTime]);
    // -----------------------------------------------
    $bookingSuccess = "Booking confirmed! {$petName}'s {$serviceType} on " . date('F j, Y', strtotime($bookDate)) . " at {$bookTime}.";
  }
}

$preselect = $_GET['s'] ?? '';
$serviceMap = ['grooming'=>'Grooming','vet'=>'Vet Checkup','walking'=>'Pet Walking','boarding'=>'Pet Boarding'];
$preselectName = $serviceMap[$preselect] ?? '';

include 'php/header.php';
?>

<div class="cursor-paw" id="cursorPaw">🐾</div>
<div class="floating-paws" id="floatingPaws"></div>

<!-- Hero Banner -->
<div style="background:linear-gradient(135deg,#ffe8d6,#FFD6A5);padding:120px 0 60px;text-align:center;">
  <div class="container">
    <div class="section-tag">✨ Premium Pet Care</div>
    <h1 style="font-family:'Baloo 2',cursive;font-size:48px;font-weight:800;color:var(--charcoal);margin:12px 0 16px;">
      Our <span class="highlight">Services</span>
    </h1>
    <p style="color:var(--brown);font-size:17px;max-width:500px;margin:0 auto;">
      Everything your furry, feathered, or fluffy friend needs — all in one loving place.
    </p>
  </div>
</div>

<!-- Services Cards -->
<div class="container" style="padding:60px 24px 20px;">
  <div class="services-grid">
    <?php
    $services = [
      ['icon'=>'✂️','key'=>'Grooming','desc'=>'Full grooming sessions including bath, trim, nail clipping & blow dry.','items'=>['Bath & Blow Dry','Haircut & Styling','Nail Trimming','Ear Cleaning'],'price'=>'₱350 – ₱850','featured'=>false],
      ['icon'=>'🩺','key'=>'Vet Checkup','desc'=>'Certified veterinarians for routine exams, vaccines & health reports.','items'=>['Full Health Screening','Vaccinations','Dental Cleaning','Parasite Treatment'],'price'=>'₱500 – ₱1,200','featured'=>true],
      ['icon'=>'🐕','key'=>'Pet Walking','desc'=>'Daily walks with certified, background-checked, and caring walkers.','items'=>['30 or 60 min walks','GPS Live Tracking','Post-walk report','Solo or group walks'],'price'=>'₱200 – ₱400/walk','featured'=>false],
      ['icon'=>'🏠','key'=>'Pet Boarding','desc'=>'Safe & cozy boarding with 24/7 supervision while you travel.','items'=>['24/7 Supervision','Feeding & Playtime','Nightly Updates','Emergency Vet Access'],'price'=>'₱600 – ₱1,000/night','featured'=>false],
    ];
    foreach($services as $svc):
    ?>
    <div class="service-card <?= $svc['featured'] ? 'featured' : '' ?>" data-tilt>
      <?php if($svc['featured']): ?><div class="service-badge">Popular</div><?php endif; ?>
      <div class="service-icon"><?= $svc['icon'] ?></div>
      <h3><?= htmlspecialchars($svc['key']) ?></h3>
      <p><?= htmlspecialchars($svc['desc']) ?></p>
      <ul class="service-list">
        <?php foreach($svc['items'] as $item): ?>
          <li><?= htmlspecialchars($item) ?></li>
        <?php endforeach; ?>
      </ul>
      <div style="font-size:20px;font-weight:800;color:<?= $svc['featured']?'white':'var(--coral)' ?>;margin-bottom:16px;">
        <?= $svc['price'] ?>
      </div>
      <button class="service-btn" onclick="selectService('<?= htmlspecialchars($svc['key']) ?>')">Book Now</button>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Booking Form -->
<div class="container" style="padding-bottom:80px;">
  <div class="booking-form-section" id="bookingSection">
    <h3>🐾 Book a Service</h3>
    <p style="text-align:center;color:var(--gray);font-size:14px;margin-bottom:28px;">
      Fill in the details below and we'll confirm your booking!
    </p>

    <?php if($bookingError): ?>
      <div class="alert alert-error">❌ <?= htmlspecialchars($bookingError) ?></div>
    <?php endif; ?>
    <?php if($bookingSuccess): ?>
      <div class="alert alert-success">✅ <?= htmlspecialchars($bookingSuccess) ?></div>
    <?php endif; ?>

    <form method="POST" action="services.php#bookingSection">
      <input type="hidden" name="book_service" value="1"/>
      <div class="form-row">
        <div class="form-group">
          <label>Your Name *</label>
          <input type="text" name="owner_name" placeholder="Full name"
                 value="<?= htmlspecialchars($_POST['owner_name'] ?? '') ?>" required/>
        </div>
        <div class="form-group">
          <label>Contact Number *</label>
          <input type="tel" name="owner_phone" placeholder="+63 912 345 6789"
                 value="<?= htmlspecialchars($_POST['owner_phone'] ?? '') ?>" required/>
        </div>
      </div>
      <div class="form-group">
        <label>Pet's Name *</label>
        <input type="text" name="pet_name" placeholder="What's your pet's name?"
               value="<?= htmlspecialchars($_POST['pet_name'] ?? '') ?>" required/>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Service Type *</label>
          <select name="service_type" id="serviceTypeSelect" required>
            <option value="">Select service...</option>
            <?php foreach(['Grooming'=>'✂️ Grooming','Vet Checkup'=>'🩺 Vet Checkup','Pet Walking'=>'🐕 Pet Walking','Pet Boarding'=>'🏠 Pet Boarding'] as $val => $label): ?>
              <option value="<?= $val ?>"
                <?php if(($preselectName===$val || ($_POST['service_type']??'')===$val)) echo 'selected'; ?>>
                <?= $label ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Pet Type</label>
          <select name="pet_type">
            <option value="">Select type...</option>
            <?php foreach(['🐶 Dog','🐱 Cat','🐰 Rabbit','🦜 Bird','Other'] as $pt): ?>
              <option <?= ($_POST['pet_type']??'')===$pt?'selected':'' ?>><?= $pt ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Preferred Date *</label>
          <input type="date" name="book_date" min="<?= date('Y-m-d') ?>"
                 value="<?= htmlspecialchars($_POST['book_date'] ?? '') ?>" required/>
        </div>
        <div class="form-group">
          <label>Preferred Time *</label>
          <select name="book_time" required>
            <option value="">Select time...</option>
            <?php foreach(['8:00 AM','9:00 AM','10:00 AM','11:00 AM','1:00 PM','2:00 PM','3:00 PM','4:00 PM'] as $t): ?>
              <option <?= ($_POST['book_time']??'')===$t?'selected':'' ?>><?= $t ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <button type="submit" class="submit-btn">🐾 Confirm Booking</button>
    </form>
  </div>
</div>

<script>
function selectService(name) {
  document.getElementById('serviceTypeSelect').value = name;
  document.getElementById('bookingSection').scrollIntoView({ behavior: 'smooth' });
}
</script>

<?php include 'php/footer.php'; ?>

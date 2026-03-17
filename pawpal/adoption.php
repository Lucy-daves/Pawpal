<?php
session_start();
$pageTitle = "Adopt a Pet – PawPal";
$currentPage = "pets";

$success = '';
$error   = '';
$formData = [];

$petOptions = [
  'Bruno (Golden Retriever)','Luna (Persian Cat)','Max (Labrador)',
  'Coco (Holland Lop Bunny)','Kiwi (African Grey Parrot)','Mochi (Scottish Fold)',
  'Rocky (German Shepherd)','Peanut (Mini Rex Rabbit)','Any pet available'
];

if($_SERVER['REQUEST_METHOD'] === 'POST') {
  $formData = array_map('trim', [
    'fname'      => $_POST['fname']    ?? '',
    'lname'      => $_POST['lname']    ?? '',
    'email'      => $_POST['email']    ?? '',
    'phone'      => $_POST['phone']    ?? '',
    'address'    => $_POST['address']  ?? '',
    'age'        => $_POST['age']      ?? '',
    'job'        => $_POST['job']      ?? '',
    'home_type'  => $_POST['home_type']  ?? '',
    'own_rent'   => $_POST['own_rent']   ?? '',
    'other_pets' => $_POST['other_pets'] ?? '',
    'kids'       => $_POST['kids']       ?? '',
    'pet_choice' => $_POST['pet_choice'] ?? '',
    'experience' => $_POST['experience'] ?? '',
    'why'        => $_POST['why']        ?? '',
    'notes'      => $_POST['notes']      ?? '',
  ]);

  if(!$formData['fname'] || !$formData['lname'] || !$formData['email'] || !$formData['phone'] || !$formData['address'] || !$formData['pet_choice'] || !$formData['why']) {
    $error = "Please fill in all required fields.";
  } elseif(!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
  } else {
    // REMOVE the comment and replace with this:
    include 'php/db.php';
    $stmt = $pdo->prepare("INSERT INTO adoptions (fname,lname,email,phone,address,home_type,pet_choice,experience,reason) VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->execute([
    $formData['fname'],
    $formData['lname'],
    $formData['email'],
    $formData['phone'],
    $formData['address'],
    $formData['home_type'],
    $formData['pet_choice'],
    $formData['experience'],
    $formData['why']
]);
    $success = "Thank you, {$formData['fname']}! Your application for <strong>{$formData['pet_choice']}</strong> has been received. We'll contact you within 24 hours! 🐾";
    $formData = []; // Clear form
  }
}

$preselectedPet = htmlspecialchars($_GET['pet'] ?? '');
include 'php/header.php';
?>

<div class="cursor-paw" id="cursorPaw">🐾</div>
<div class="floating-paws" id="floatingPaws"></div>

<!-- Hero -->
<div style="background:linear-gradient(135deg,#ffe8d6,#FFD6A5);padding:120px 0 60px;text-align:center;">
  <div class="container">
    <div style="font-size:64px;margin-bottom:16px;">🐾</div>
    <div class="section-tag">Give Love, Get Love</div>
    <h1 style="font-family:'Baloo 2',cursive;font-size:48px;font-weight:800;color:var(--charcoal);margin:12px 0 16px;">
      Start Your <span class="highlight">Adoption</span> Journey
    </h1>
    <p style="color:var(--brown);font-size:17px;max-width:520px;margin:0 auto;">
      Fill out this application and our team will reach out within 24 hours.
    </p>
  </div>
</div>

<!-- Steps -->
<div class="container" style="padding:60px 24px 0;">
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:24px;margin-bottom:60px;">
    <?php
    $steps = [
      ['📋','1. Apply','Fill out the adoption form below with your details.'],
      ['📞','2. Interview','Our team will call you for a friendly 10-min chat.'],
      ['🏠','3. Home Visit','A quick visit to ensure a safe environment for the pet.'],
      ['🐾','4. Adopt!','Meet your new best friend and bring them home!'],
    ];
    foreach($steps as $step):
    ?>
    <div style="background:white;border-radius:20px;padding:28px;text-align:center;box-shadow:var(--shadow);">
      <div style="font-size:42px;margin-bottom:12px;"><?= $step[0] ?></div>
      <div style="font-family:'Baloo 2',cursive;font-weight:800;font-size:16px;color:var(--charcoal);margin-bottom:8px;"><?= $step[1] ?></div>
      <p style="font-size:13px;color:var(--gray);"><?= $step[2] ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Adoption Form -->
<div class="container" style="padding-bottom:80px;">
  <div class="adoption-form-section" id="applicationForm">
    <h3>🐾 Adoption Application Form</h3>
    <p style="color:var(--gray);font-size:14px;margin-bottom:24px;">Fields marked with * are required.</p>

    <?php if($error): ?>
      <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if($success): ?>
      <div class="alert alert-success">✅ <?= $success ?></div>
    <?php endif; ?>

    <form method="POST" action="adoption.php#applicationForm">

      <div class="form-section-title">👤 Personal Information</div>
      <div class="form-row">
        <div class="form-group">
          <label>First Name *</label>
          <input type="text" name="fname" placeholder="Juan"
                 value="<?= htmlspecialchars($formData['fname'] ?? '') ?>" required/>
        </div>
        <div class="form-group">
          <label>Last Name *</label>
          <input type="text" name="lname" placeholder="Dela Cruz"
                 value="<?= htmlspecialchars($formData['lname'] ?? '') ?>" required/>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Email Address *</label>
          <input type="email" name="email" placeholder="you@example.com"
                 value="<?= htmlspecialchars($formData['email'] ?? '') ?>" required/>
        </div>
        <div class="form-group">
          <label>Phone Number *</label>
          <input type="tel" name="phone" placeholder="+63 912 345 6789"
                 value="<?= htmlspecialchars($formData['phone'] ?? '') ?>" required/>
        </div>
      </div>
      <div class="form-group">
        <label>Complete Address *</label>
        <input type="text" name="address" placeholder="Street, Barangay, City, Province"
               value="<?= htmlspecialchars($formData['address'] ?? '') ?>" required/>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Age</label>
          <input type="number" name="age" placeholder="25" min="18" max="99"
                 value="<?= htmlspecialchars($formData['age'] ?? '') ?>"/>
        </div>
        <div class="form-group">
          <label>Occupation</label>
          <input type="text" name="job" placeholder="Your job or profession"
                 value="<?= htmlspecialchars($formData['job'] ?? '') ?>"/>
        </div>
      </div>

      <div class="form-section-title">🏠 Home Information</div>
      <div class="form-row">
        <div class="form-group">
          <label>Home Type *</label>
          <select name="home_type" required>
            <option value="">Select...</option>
            <?php foreach(['House with yard','House without yard','Apartment / Condo','Shared house'] as $ht): ?>
              <option <?= ($formData['home_type']??'')===$ht?'selected':'' ?>><?= $ht ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Own or Rent?</label>
          <select name="own_rent">
            <option value="">Select...</option>
            <?php foreach(['Own','Rent','Living with family'] as $o): ?>
              <option <?= ($formData['own_rent']??'')===$o?'selected':'' ?>><?= $o ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Other pets at home?</label>
          <select name="other_pets">
            <option value="">Select...</option>
            <?php foreach(['No other pets','1 dog','1 cat','Multiple pets'] as $op): ?>
              <option <?= ($formData['other_pets']??'')===$op?'selected':'' ?>><?= $op ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Children in home?</label>
          <select name="kids">
            <option value="">Select...</option>
            <?php foreach(['No children','Children under 5','Children 5–12','Teenagers','Adult children'] as $k): ?>
              <option <?= ($formData['kids']??'')===$k?'selected':'' ?>><?= $k ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-section-title">🐾 Pet Preference</div>
      <div class="form-row">
        <div class="form-group">
          <label>Which pet? *</label>
          <select name="pet_choice" required>
            <option value="">Select pet...</option>
            <?php foreach($petOptions as $po): ?>
              <?php $sel = ($preselectedPet && strpos($po, $preselectedPet) !== false) || ($formData['pet_choice']??'')===$po; ?>
              <option <?= $sel?'selected':'' ?>><?= htmlspecialchars($po) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Pet Experience?</label>
          <select name="experience">
            <option value="">Select...</option>
            <?php foreach(['First-time owner','Had pets before','Experienced owner'] as $ex): ?>
              <option <?= ($formData['experience']??'')===$ex?'selected':'' ?>><?= $ex ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Why do you want to adopt? *</label>
        <textarea name="why" placeholder="Tell us why you want to adopt and what kind of home you can provide..." required><?= htmlspecialchars($formData['why'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Any other notes?</label>
        <textarea name="notes" placeholder="Anything else we should know..."><?= htmlspecialchars($formData['notes'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="submit-btn" style="margin-top:8px;">🐾 Submit Adoption Application</button>
    </form>
  </div>
</div>

<?php include 'php/footer.php'; ?>

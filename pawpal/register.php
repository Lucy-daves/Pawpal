<?php
session_start();
$pageTitle = "Register – PawPal";
$currentPage = "register";

if(isset($_SESSION['user'])) { header("Location: index.php"); exit; }

$error = '';
$success = '';
$formData = [];

if($_SERVER['REQUEST_METHOD'] === 'POST') {
  $formData = [
    'fname'    => trim($_POST['fname'] ?? ''),
    'lname'    => trim($_POST['lname'] ?? ''),
    'email'    => trim($_POST['email'] ?? ''),
    'phone'    => trim($_POST['phone'] ?? ''),
    'password' => $_POST['password'] ?? '',
    'confirm'  => $_POST['confirm'] ?? '',
    'petpref'  => $_POST['petpref'] ?? '',
  ];

  // Validation
  if(empty($formData['fname']) || empty($formData['lname']) || empty($formData['email']) || empty($formData['password'])) {
    $error = "Please fill in all required fields.";
  } elseif(!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
  } elseif(strlen($formData['password']) < 8) {
    $error = "Password must be at least 8 characters.";
  } elseif($formData['password'] !== $formData['confirm']) {
    $error = "Passwords do not match!";
  } elseif(!isset($_POST['terms'])) {
    $error = "You must agree to the Terms of Service.";
  } else {
    // -----------------------------------------------
    // TODO: Save user to database
    // Example:
    //   include 'php/db.php';
    //   $hashed = password_hash($formData['password'], PASSWORD_DEFAULT);
    //   $stmt = $pdo->prepare("INSERT INTO users (fname,lname,email,phone,password,pet_pref) VALUES (?,?,?,?,?,?)");
    //   $stmt->execute([$formData['fname'],$formData['lname'],$formData['email'],$formData['phone'],$hashed,$formData['petpref']]);
    // -----------------------------------------------
    $_SESSION['user'] = ['fname' => $formData['fname'], 'email' => $formData['email']];
    $success = "Welcome to PawPal, " . htmlspecialchars($formData['fname']) . "! 🎉";
  }
}

include 'php/header.php';
?>

<div class="cursor-paw" id="cursorPaw">🐾</div>
<div class="floating-paws" id="floatingPaws"></div>

<div class="auth-page">
  <div class="auth-card" style="max-width:520px;">
    <a href="index.php" class="back-home">← Back to Home</a>
    <div class="auth-logo">🐾</div>
    <h2 class="auth-title">Join PawPal!</h2>
    <p class="auth-subtitle">Create your account and start your pet journey</p>

    <?php if($error): ?>
      <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if($success): ?>
      <div class="alert alert-success">✅ <?= $success ?></div>
      <script>setTimeout(()=>window.location.href='index.php', 2000);</script>
    <?php endif; ?>

    <form method="POST" action="register.php">
      <div class="form-row">
        <div class="form-group">
          <label><i class="fas fa-user"></i> First Name *</label>
          <input type="text" name="fname" placeholder="Juan"
                 value="<?= htmlspecialchars($formData['fname'] ?? '') ?>" required/>
        </div>
        <div class="form-group">
          <label><i class="fas fa-user"></i> Last Name *</label>
          <input type="text" name="lname" placeholder="Dela Cruz"
                 value="<?= htmlspecialchars($formData['lname'] ?? '') ?>" required/>
        </div>
      </div>
      <div class="form-group">
        <label><i class="fas fa-envelope"></i> Email Address *</label>
        <input type="email" name="email" placeholder="you@example.com"
               value="<?= htmlspecialchars($formData['email'] ?? '') ?>" required/>
      </div>
      <div class="form-group">
        <label><i class="fas fa-phone"></i> Phone Number</label>
        <input type="tel" name="phone" placeholder="+63 912 345 6789"
               value="<?= htmlspecialchars($formData['phone'] ?? '') ?>"/>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label><i class="fas fa-lock"></i> Password *</label>
          <input type="password" name="password" placeholder="Min 8 characters" required/>
        </div>
        <div class="form-group">
          <label><i class="fas fa-lock"></i> Confirm Password *</label>
          <input type="password" name="confirm" placeholder="Repeat password" required/>
        </div>
      </div>
      <div class="form-group">
        <label><i class="fas fa-paw"></i> Pet Preference</label>
        <select name="petpref">
          <option value="">Select preference...</option>
          <option value="dog"   <?= ($formData['petpref']??'')==='dog'?'selected':'' ?>>🐶 Dog</option>
          <option value="cat"   <?= ($formData['petpref']??'')==='cat'?'selected':'' ?>>🐱 Cat</option>
          <option value="rabbit"<?= ($formData['petpref']??'')==='rabbit'?'selected':'' ?>>🐰 Rabbit</option>
          <option value="bird"  <?= ($formData['petpref']??'')==='bird'?'selected':'' ?>>🦜 Bird</option>
          <option value="any"   <?= ($formData['petpref']??'')==='any'?'selected':'' ?>>Any pet is fine!</option>
        </select>
      </div>

      <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:16px;text-align:left;">
        <input type="checkbox" name="terms" id="terms" style="margin-top:3px;width:auto;cursor:pointer;" required/>
        <label for="terms" style="font-size:13px;color:var(--gray);cursor:pointer;">
          I agree to the <a href="#" style="color:var(--coral);">Terms of Service</a> and
          <a href="#" style="color:var(--coral);">Privacy Policy</a>
        </label>
      </div>

      <button type="submit" class="auth-btn">🐾 Create My Account</button>
    </form>

    <div class="auth-switch" style="margin-top:20px;">
      Already have an account? <a href="login.php">Login here</a>
    </div>
  </div>
</div>

<?php include 'php/footer.php'; ?>

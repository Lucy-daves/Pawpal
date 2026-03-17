<?php
session_start();
$pageTitle = "Login – PawPal";
$currentPage = "login";

// Redirect if already logged in
if(isset($_SESSION['user'])) {
  header("Location: index.php");
  exit;
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email    = trim($_POST['email'] ?? '');
  $password = trim($_POST['password'] ?? '');

  if(empty($email) || empty($password)) {
    $error = "Please fill in all fields.";
  } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
  } else {
    // -----------------------------------------------
    // TODO: Replace this demo check with real DB query
    // Example DB query (after setting up db.php):
    //   include 'php/db.php';
    //   $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    //   $stmt->execute([$email]);
    //   $user = $stmt->fetch();
    //   if($user && password_verify($password, $user['password'])) { ... }
    // -----------------------------------------------
    if($email === 'demo@pawpal.com' && $password === 'demo1234') {
      $_SESSION['user'] = ['fname' => 'Demo', 'email' => $email];
      $success = "Login successful! Redirecting...";
    } else {
      $error = "Invalid email or password. Try demo@pawpal.com / demo1234";
    }
  }
}

include 'php/header.php';
?>

<div class="cursor-paw" id="cursorPaw">🐾</div>
<div class="floating-paws" id="floatingPaws"></div>

<div class="auth-page">
  <div class="auth-card">
    <a href="index.php" class="back-home">← Back to Home</a>
    <div class="auth-logo">🐾</div>
    <h2 class="auth-title">Welcome Back!</h2>
    <p class="auth-subtitle">Log in to find your perfect pet companion</p>

    <?php if($error): ?>
      <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if($success): ?>
      <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
      <script>setTimeout(()=>window.location.href='index.php', 1500);</script>
    <?php endif; ?>

    <form method="POST" action="login.php" id="loginForm">
      <div class="form-group">
        <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
        <input type="email" name="email" id="email" placeholder="you@example.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required/>
      </div>
      <div class="form-group">
        <label for="password"><i class="fas fa-lock"></i> Password</label>
        <input type="password" name="password" id="password" placeholder="Enter your password" required/>
      </div>

      <div style="text-align:right; margin-bottom:16px;">
        <a href="#" style="color:var(--coral); font-size:13px; font-weight:600; text-decoration:none;">Forgot password?</a>
      </div>

      <button type="submit" class="auth-btn">
        <i class="fas fa-sign-in-alt"></i> Login to PawPal
      </button>
    </form>

    <div class="auth-divider">demo account</div>
    <div style="background:var(--cream); border-radius:12px; padding:14px 18px; text-align:left; font-size:13px; color:var(--brown); margin-bottom:16px; border:1px dashed var(--peach);">
      🐾 <strong>Email:</strong> demo@pawpal.com<br/>
      🔑 <strong>Password:</strong> demo1234
    </div>

    <div class="auth-switch">
      Don't have an account? <a href="register.php">Sign up free</a>
    </div>
  </div>
</div>

<?php include 'php/footer.php'; ?>

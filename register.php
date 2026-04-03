<?php
session_start();
include("db.php");

$error = "";
$success = "";

function make_captcha() {
    $a = rand(1, 9);
    $b = rand(1, 9);
    $_SESSION['captcha_answer'] = $a + $b;
    return "$a + $b";
}

// Only make captcha on first load
if (!isset($_SESSION['captcha_answer'])) {
    $captcha_question = make_captcha();
} else {
    $captcha_question = "? + ? (answer the question below)";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $captcha  = $_POST['captcha'];

    if ((int)$captcha !== (int)$_SESSION['captcha_answer']) {
        $error = "Captcha answer is wrong!";
    } elseif ($password != $confirm) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } else {
        $sql = "SELECT * FROM users WHERE username = '{$username}'";
        $rst = mysqli_query($mysqli, $sql);
        if (mysqli_num_rows($rst) > 0) {
            $error = "Username already taken!";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, password_hash) VALUES ('{$username}', '{$password_hash}')";
            mysqli_query($mysqli, $sql);
            $success = "Account created! You can now login.";
        }
    }

    // Make new captcha after checking
    $captcha_question = make_captcha();
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width:400px;">

<h1>Register</h1>

<?php if ($error): ?>
  <div class="alert alert-danger"><?=$error?></div>
<?php endif; ?>

<?php if ($success): ?>
  <div class="alert alert-success"><?=$success?>
    <a href="login.php">Login here</a>
  </div>
<?php endif; ?>

<form method="post" action="register.php">
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input type="text" name="username" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required>
    <div class="form-text">At least 6 characters</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input type="password" name="confirm_password" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Captcha: what is <?=$captcha_question?>?</label>
    <input type="number" name="captcha" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary w-100">Register</button>
</form>

<p class="mt-3 text-center">
  Already have an account? <a href="login.php">Login here</a>
</p>

</div>
</body>
</html>
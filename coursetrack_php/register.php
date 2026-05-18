<?php
require_once 'includes/db.php';

if (isLoggedIn()) { header("Location: index.php"); exit(); }

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    if (!$username || !$password) {
        $error = "Username and password are required.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check for duplicate username
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username \"$username\" is already taken. Choose another.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $ins->bind_param("ss", $username, $hashed);
            $ins->execute();
            $ins->close();

            logActivity($conn, $username, 'REGISTER', 'user', null,
                "User \"$username\" registered an account.");

            $success = "Account created! You can now log in.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>CourseTrack – Register</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"/>
  <style>
    :root{--bg:#0d0f14;--surface:#151820;--surface2:#1c2030;--border:#252a3a;
      --accent:#4f8ef7;--accent2:#7c5cfc;--text:#e8eaf0;--muted:#6b7280;
      --red:#ef4444;--green:#22c55e}
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);
      min-height:100vh;display:grid;place-items:center;padding:20px}
    .card{background:var(--surface);border:1px solid var(--border);border-radius:16px;
      padding:40px;width:100%;max-width:420px}
    .logo{text-align:center;margin-bottom:32px}
    .logo h1{font-family:'Syne',sans-serif;font-size:28px;font-weight:800;
      background:linear-gradient(135deg,var(--accent),var(--accent2));
      -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
    .logo p{color:var(--muted);font-size:13px;margin-top:4px}
    .form-group{margin-bottom:18px}
    .form-label{display:block;font-size:12px;font-weight:600;text-transform:uppercase;
      letter-spacing:.06em;color:var(--muted);margin-bottom:6px}
    .form-control{width:100%;padding:11px 14px;background:var(--surface2);border:1px solid var(--border);
      border-radius:8px;color:var(--text);font-family:'DM Sans',sans-serif;font-size:14px;outline:none;
      transition:border-color .15s}
    .form-control:focus{border-color:var(--accent2)}
    .btn-submit{width:100%;padding:12px;background:var(--accent2);color:#fff;border:none;
      border-radius:8px;font-family:'Syne',sans-serif;font-size:15px;font-weight:700;
      cursor:pointer;transition:background .15s}
    .btn-submit:hover{background:#6a4de0}
    .auth-footer{text-align:center;margin-top:24px;font-size:13px;color:var(--muted)}
    .auth-footer a{color:var(--accent);text-decoration:none}
    .msg{padding:11px 14px;border-radius:8px;font-size:13px;margin-bottom:16px}
    .msg.error  {background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.3);color:var(--red)}
    .msg.success{background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.3);color:var(--green)}
  </style>
</head>
<body>
<div class="card">
  <div class="logo">
    <h1>CourseTrack</h1>
    <p>Create a new account</p>
  </div>

  <?php if ($error):   ?><div class="msg error">⚠️ <?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if ($success): ?><div class="msg success">✅ <?= htmlspecialchars($success) ?> <a href="login.php" style="color:inherit;font-weight:600">Login →</a></div><?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" placeholder="Choose a unique username" required/>
    </div>
    <div class="form-group">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" placeholder="Create a password" required/>
    </div>
    <div class="form-group">
      <label class="form-label">Confirm Password</label>
      <input type="password" name="confirm" class="form-control" placeholder="Repeat your password" required/>
    </div>
    <button type="submit" class="btn-submit">Create Account →</button>
  </form>

  <div class="auth-footer">
    Already have an account? <a href="login.php">Sign in</a>
  </div>
</div>
</body>
</html>

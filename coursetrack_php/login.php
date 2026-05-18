<?php
require_once 'includes/db.php';

// Already logged in → go to dashboard
if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_id']  = $user['id'];

        logActivity($conn, $username, 'LOGIN', 'user', null,
            "User \"$username\" logged in.");

        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>CourseTrack – Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"/>
  <style>
    :root{--bg:#0d0f14;--surface:#151820;--surface2:#1c2030;--border:#252a3a;
      --accent:#4f8ef7;--accent2:#7c5cfc;--text:#e8eaf0;--muted:#6b7280;--red:#ef4444}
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
    .form-control:focus{border-color:var(--accent)}
    .btn-submit{width:100%;padding:12px;background:var(--accent);color:#fff;border:none;
      border-radius:8px;font-family:'Syne',sans-serif;font-size:15px;font-weight:700;
      cursor:pointer;transition:background .15s}
    .btn-submit:hover{background:#3a7de8}
    .auth-footer{text-align:center;margin-top:24px;font-size:13px;color:var(--muted)}
    .auth-footer a{color:var(--accent);text-decoration:none}
    .error-msg{padding:11px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;
      background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.3);color:var(--red)}
  </style>
</head>
<body>
<div class="card">
  <div class="logo">
    <h1>CourseTrack</h1>
    <p>Sign in to your account</p>
  </div>

  <?php if ($error): ?>
    <div class="error-msg">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" placeholder="Enter username" required autocomplete="username"/>
    </div>
    <div class="form-group">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" placeholder="Enter password" required/>
    </div>
    <button type="submit" class="btn-submit">Sign In →</button>
  </form>

  <div class="auth-footer">
    Don't have an account? <a href="register.php">Register here</a>
  </div>
</div>
</body>
</html>

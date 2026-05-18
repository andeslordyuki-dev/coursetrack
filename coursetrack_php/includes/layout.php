<?php
// includes/layout.php  – call render_header($title) and render_footer()
function render_header($page_title = '') {
    $user = $_SESSION['username'] ?? '';
    $avatar = strtoupper(substr($user, 0, 1));
    $cur = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>CourseTrack – <?= htmlspecialchars($page_title) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
  <style>
    :root{
      --bg:#0d0f14;--surface:#151820;--surface2:#1c2030;
      --border:#252a3a;--accent:#4f8ef7;--accent2:#7c5cfc;
      --green:#22c55e;--amber:#f59e0b;--red:#ef4444;
      --text:#e8eaf0;--muted:#6b7280;--sidebar:240px;
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex}

    /* SIDEBAR */
    .sidebar{width:var(--sidebar);background:var(--surface);border-right:1px solid var(--border);
      display:flex;flex-direction:column;position:fixed;top:0;left:0;bottom:0;z-index:100}
    .sb-logo{padding:24px 20px 20px;border-bottom:1px solid var(--border)}
    .sb-logo h1{font-family:'Syne',sans-serif;font-size:20px;font-weight:800;
      background:linear-gradient(135deg,var(--accent),var(--accent2));
      -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
    .sb-logo p{font-size:11px;color:var(--muted);margin-top:2px;text-transform:uppercase;letter-spacing:.05em}
    .sb-nav{flex:1;padding:16px 12px;overflow-y:auto}
    .nav-sec{font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);
      padding:12px 8px 6px;font-weight:600}
    .nav-link{display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:8px;
      color:var(--muted);text-decoration:none;font-size:14px;transition:all .15s;margin-bottom:2px}
    .nav-link:hover{background:var(--surface2);color:var(--text)}
    .nav-link.active{background:rgba(79,142,247,.12);color:var(--accent);font-weight:500}
    .sb-foot{padding:16px 12px;border-top:1px solid var(--border)}
    .user-pill{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:8px;background:var(--surface2)}
    .avatar{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));
      display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;
      font-size:13px;font-weight:700;color:#fff;flex-shrink:0}
    .user-name{font-size:13px;font-weight:500;flex:1}
    .logout-link{font-size:12px;color:var(--muted);text-decoration:none;padding:3px 6px;border-radius:4px;transition:color .15s}
    .logout-link:hover{color:var(--red)}

    /* MAIN */
    .main{margin-left:var(--sidebar);flex:1;display:flex;flex-direction:column;min-height:100vh}
    .topbar{padding:20px 32px;border-bottom:1px solid var(--border);display:flex;align-items:center;
      justify-content:space-between;background:var(--surface);position:sticky;top:0;z-index:50}
    .topbar h2{font-family:'Syne',sans-serif;font-size:18px;font-weight:700}
    .content{padding:32px;flex:1}

    /* FLASH */
    .flash{padding:12px 16px;border-radius:8px;font-size:14px;margin-bottom:20px;display:flex;align-items:center;gap:8px}
    .flash.success{background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.3);color:var(--green)}
    .flash.error  {background:rgba(239,68,68,.12); border:1px solid rgba(239,68,68,.3); color:var(--red)}

    /* CARD */
    .card{background:var(--surface);border:1px solid var(--border);border-radius:12px;overflow:hidden}
    .card-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
    .card-title{font-family:'Syne',sans-serif;font-size:15px;font-weight:700}

    /* TABLE */
    .tbl-wrap{overflow-x:auto}
    table{width:100%;border-collapse:collapse;font-size:13.5px}
    thead th{background:var(--surface2);padding:12px 16px;text-align:left;font-weight:600;
      font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);white-space:nowrap}
    tbody tr{border-bottom:1px solid var(--border);transition:background .1s}
    tbody tr:last-child{border-bottom:none}
    tbody tr:hover{background:var(--surface2)}
    tbody td{padding:12px 16px;vertical-align:middle}

    /* BADGES */
    .badge{display:inline-flex;align-items:center;padding:3px 9px;border-radius:99px;font-size:11px;font-weight:600}
    .b-blue  {background:rgba(79,142,247,.15);color:var(--accent)}
    .b-green {background:rgba(34,197,94,.15); color:var(--green)}
    .b-amber {background:rgba(245,158,11,.15);color:var(--amber)}
    .b-red   {background:rgba(239,68,68,.15); color:var(--red)}
    .b-purple{background:rgba(124,92,252,.15);color:var(--accent2)}
    .b-muted {background:rgba(107,114,128,.15);color:var(--muted)}

    /* BUTTONS */
    .btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;
      font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;border:none;
      transition:all .15s;font-family:'DM Sans',sans-serif}
    .btn-primary{background:var(--accent);color:#fff}
    .btn-primary:hover{background:#3a7de8}
    .btn-danger{background:rgba(239,68,68,.15);color:var(--red);border:1px solid rgba(239,68,68,.3)}
    .btn-danger:hover{background:rgba(239,68,68,.25)}
    .btn-ghost{background:var(--surface2);color:var(--text);border:1px solid var(--border)}
    .btn-ghost:hover{background:var(--border)}
    .btn-sm{padding:5px 10px;font-size:12px}

    /* FORMS */
    .form-group{margin-bottom:18px}
    .form-label{display:block;font-size:12px;font-weight:600;letter-spacing:.05em;
      text-transform:uppercase;color:var(--muted);margin-bottom:6px}
    .form-control{width:100%;padding:10px 14px;background:var(--surface2);border:1px solid var(--border);
      border-radius:8px;color:var(--text);font-family:'DM Sans',sans-serif;font-size:14px;
      transition:border-color .15s;outline:none}
    .form-control:focus{border-color:var(--accent)}
    .form-control::placeholder{color:var(--muted)}
    select.form-control option{background:var(--surface2)}
    .search-bar{display:flex;gap:8px;align-items:center}

    /* STATS */
    .stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px}
    .stat-card{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:20px 24px}
    .stat-label{font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;font-weight:600}
    .stat-value{font-family:'Syne',sans-serif;font-size:36px;font-weight:800;margin-top:4px}
    .c-blue{color:var(--accent)}.c-green{color:var(--green)}.c-purple{color:var(--accent2)}

    /* EMPTY */
    .empty{text-align:center;padding:60px 20px;color:var(--muted)}
    .empty .ico{font-size:40px;margin-bottom:12px}

    .log-details{font-size:12.5px;color:var(--muted);max-width:420px}
  </style>
</head>
<body>
<?php if ($user): ?>
<aside class="sidebar">
  <div class="sb-logo">
    <h1>CourseTrack</h1>
    <p>One-to-Many System</p>
  </div>
  <nav class="sb-nav">
    <div class="nav-sec">Main</div>
    <a href="index.php"   class="nav-link <?= $cur=='index.php'   ?'active':'' ?>">🏠 Dashboard</a>
    <div class="nav-sec" style="margin-top:8px">Records</div>
    <a href="courses.php" class="nav-link <?= strpos($cur,'course')!==false?'active':'' ?>">📚 Courses</a>
    <a href="classes.php" class="nav-link <?= strpos($cur,'class')!==false ?'active':'' ?>">🏫 Classes</a>
    <div class="nav-sec" style="margin-top:8px">System</div>
    <a href="logs.php"    class="nav-link <?= $cur=='logs.php'    ?'active':'' ?>">📋 Activity Logs</a>
  </nav>
  <div class="sb-foot">
    <div class="user-pill">
      <div class="avatar"><?= $avatar ?></div>
      <span class="user-name"><?= htmlspecialchars($user) ?></span>
      <a href="logout.php" class="logout-link" title="Logout">⏻</a>
    </div>
  </div>
</aside>
<?php endif; ?>
<main class="main">
<?php if ($user): ?>
  <div class="topbar">
    <h2><?= htmlspecialchars($page_title) ?></h2>
    <div id="topbar-actions"></div>
  </div>
<?php endif; ?>
  <div class="content">
<?php
    $flash = getFlash();
    if ($flash):
?>
    <div class="flash <?= $flash['type'] ?>">
      <?= $flash['type']==='success' ? '✅' : '⚠️' ?> <?= htmlspecialchars($flash['msg']) ?>
    </div>
<?php endif; ?>
<?php
}

function render_footer() {
?>
  </div><!-- /.content -->
</main>
</body>
</html>
<?php
}

function action_badge($action) {
    $map = [
        'CREATE'   => 'b-green',
        'UPDATE'   => 'b-amber',
        'DELETE'   => 'b-red',
        'READ'     => 'b-blue',
        'LOGIN'    => 'b-blue',
        'LOGOUT'   => 'b-muted',
        'REGISTER' => 'b-purple',
    ];
    $cls = $map[$action] ?? 'b-muted';
    return "<span class='badge $cls'>$action</span>";
}
?>

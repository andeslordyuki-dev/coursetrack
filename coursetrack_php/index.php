<?php
require_once 'includes/db.php';
require_once 'includes/layout.php';
requireLogin();

$course_count = $conn->query("SELECT COUNT(*) FROM courses")->fetch_row()[0];
$class_count  = $conn->query("SELECT COUNT(*) FROM classes")->fetch_row()[0];
$log_count    = $conn->query("SELECT COUNT(*) FROM activity_logs")->fetch_row()[0];
$recent_logs  = $conn->query("SELECT * FROM activity_logs ORDER BY id DESC LIMIT 5");

render_header("Dashboard");
?>
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">📚 Total Courses</div>
    <div class="stat-value c-blue"><?= $course_count ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">🏫 Total Classes</div>
    <div class="stat-value c-green"><?= $class_count ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">📋 Activity Logs</div>
    <div class="stat-value c-purple"><?= $log_count ?></div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title">Recent Activity</span>
    <a href="logs.php" class="btn btn-ghost btn-sm">View all logs →</a>
  </div>
  <div class="tbl-wrap">
    <?php if ($recent_logs->num_rows > 0): ?>
    <table>
      <thead>
        <tr><th>When</th><th>User</th><th>Action</th><th>Entity</th><th>Details</th></tr>
      </thead>
      <tbody>
        <?php while ($log = $recent_logs->fetch_assoc()): ?>
        <tr>
          <td style="color:var(--muted);font-size:12px;white-space:nowrap"><?= $log['performed_at'] ?></td>
          <td><span class="badge b-purple"><?= htmlspecialchars($log['username']) ?></span></td>
          <td><?= action_badge($log['action']) ?></td>
          <td style="text-transform:capitalize"><?= htmlspecialchars($log['entity_type']) ?></td>
          <td class="log-details"><?= htmlspecialchars($log['details']) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty"><div class="ico">📋</div><p>No activity yet.</p></div>
    <?php endif; ?>
  </div>
</div>

<div style="margin-top:20px;display:grid;grid-template-columns:1fr 1fr;gap:16px">
  <a href="course_add.php" class="btn btn-primary" style="justify-content:center">+ Add New Course</a>
  <a href="class_add.php"  class="btn btn-ghost"   style="justify-content:center;border-color:var(--accent2);color:var(--accent2)">+ Add New Class</a>
</div>

<?php render_footer(); ?>

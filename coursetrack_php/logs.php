<?php
require_once 'includes/db.php';
require_once 'includes/layout.php';
requireLogin();

$q      = trim($_GET['q']      ?? '');
$action = trim($_GET['action'] ?? '');
$entity = trim($_GET['entity'] ?? '');

$sql    = "SELECT * FROM activity_logs WHERE 1=1";
$params = [];
$types  = '';

if ($q !== '') {
    $sql    .= " AND (username LIKE ? OR details LIKE ?)";
    $like    = "%$q%";
    $params  = array_merge($params, [$like, $like]);
    $types  .= 'ss';
}
if ($action !== '') {
    $sql    .= " AND action = ?";
    $params[]= $action;
    $types  .= 's';
}
if ($entity !== '') {
    $sql    .= " AND entity_type = ?";
    $params[]= $entity;
    $types  .= 's';
}

$sql .= " ORDER BY id DESC";

if ($params) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $logs = $stmt->get_result();
    $stmt->close();
} else {
    $logs = $conn->query($sql);
}

// Log that the user viewed the logs page
logActivity($conn, currentUser(), 'READ', 'activity_logs', null,
    "User \"" . currentUser() . "\" viewed the activity logs page.");

render_header("Activity Logs");
?>

<!-- FILTERS -->
<div class="card" style="margin-bottom:16px;padding:20px 24px">
  <form method="GET" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">
    <div>
      <label class="form-label">Search</label>
      <input type="text" name="q" class="form-control" placeholder="Username or details…"
             value="<?= htmlspecialchars($q) ?>" style="width:200px"/>
    </div>
    <div>
      <label class="form-label">Action</label>
      <select name="action" class="form-control" style="width:140px">
        <option value="">All Actions</option>
        <?php foreach (['CREATE','READ','UPDATE','DELETE','LOGIN','LOGOUT','REGISTER'] as $a): ?>
        <option value="<?= $a ?>" <?= $action===$a?'selected':'' ?>><?= $a ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="form-label">Entity</label>
      <select name="entity" class="form-control" style="width:150px">
        <option value="">All Entities</option>
        <?php foreach (['course','class','user','activity_logs'] as $e): ?>
        <option value="<?= $e ?>" <?= $entity===$e?'selected':'' ?>><?= $e ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">🔍 Filter</button>
    <a href="logs.php" class="btn btn-ghost">✕ Reset</a>
  </form>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title">📋 All Activity Logs</span>
    <span style="font-size:13px;color:var(--muted)">
      <?= $logs->num_rows ?> record(s) —
      <strong style="color:var(--red)">Read-only. Editing and deleting are not allowed.</strong>
    </span>
  </div>

  <div class="tbl-wrap">
    <?php if ($logs->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Timestamp</th>
          <th>Username</th>
          <th>Action</th>
          <th>Entity</th>
          <th>Entity ID</th>
          <th>Details</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($log = $logs->fetch_assoc()): ?>
        <tr>
          <td style="color:var(--muted)"><?= $log['id'] ?></td>
          <td style="color:var(--muted);font-size:12px;white-space:nowrap"><?= $log['performed_at'] ?></td>
          <td><span class="badge b-purple"><?= htmlspecialchars($log['username']) ?></span></td>
          <td><?= action_badge($log['action']) ?></td>
          <td style="text-transform:capitalize;font-size:13px"><?= htmlspecialchars($log['entity_type']) ?></td>
          <td style="color:var(--muted)"><?= $log['entity_id'] ?? '—' ?></td>
          <td class="log-details"><?= htmlspecialchars($log['details']) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty">
      <div class="ico">📋</div>
      <p>No logs found matching your filters.</p>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php render_footer(); ?>

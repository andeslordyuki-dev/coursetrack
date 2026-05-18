<?php
require_once 'includes/db.php';
require_once 'includes/layout.php';
requireLogin();

$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $like = "%$q%";
    $stmt = $conn->prepare("
        SELECT cl.*, co.course_name, co.course_code
        FROM classes cl
        JOIN courses co ON cl.course_id = co.id
        WHERE cl.class_code LIKE ? OR cl.instructor LIKE ?
           OR cl.room LIKE ? OR co.course_name LIKE ?
        ORDER BY cl.id DESC
    ");
    $stmt->bind_param("ssss", $like, $like, $like, $like);
    $stmt->execute();
    $classes = $stmt->get_result();
    $stmt->close();
} else {
    $classes = $conn->query("
        SELECT cl.*, co.course_name, co.course_code
        FROM classes cl
        JOIN courses co ON cl.course_id = co.id
        ORDER BY cl.id DESC
    ");
}

render_header("Classes (Child Entity)");
?>
<div style="display:flex;justify-content:flex-end;margin-bottom:16px">
  <a href="class_add.php" class="btn btn-primary">+ Add Class</a>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title">All Classes</span>
    <form method="GET" class="search-bar">
      <input type="text" name="q" class="form-control" placeholder="Search by code, instructor, room…" value="<?= htmlspecialchars($q) ?>" style="width:260px"/>
      <button type="submit" class="btn btn-ghost">🔍 Search</button>
      <?php if ($q): ?><a href="classes.php" class="btn btn-ghost">✕ Clear</a><?php endif; ?>
    </form>
  </div>

  <?php if ($q): ?>
  <div style="padding:10px 24px;font-size:13px;color:var(--muted);border-bottom:1px solid var(--border)">
    Showing <?= $classes->num_rows ?> result(s) for <strong style="color:var(--text)">"<?= htmlspecialchars($q) ?>"</strong>
  </div>
  <?php endif; ?>

  <div class="tbl-wrap">
    <?php if ($classes->num_rows > 0): ?>
    <table>
      <thead>
        <tr><th>#</th><th>Class Code</th><th>Course</th><th>Instructor</th><th>Schedule</th><th>Room</th><th>Slots</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php while ($cl = $classes->fetch_assoc()): ?>
        <tr>
          <td style="color:var(--muted)"><?= $cl['id'] ?></td>
          <td><span class="badge b-green"><?= htmlspecialchars($cl['class_code']) ?></span></td>
          <td>
            <span class="badge b-blue"><?= htmlspecialchars($cl['course_code']) ?></span>
            <span style="font-size:12px;color:var(--muted);margin-left:4px"><?= htmlspecialchars($cl['course_name']) ?></span>
          </td>
          <td><?= htmlspecialchars($cl['instructor']) ?></td>
          <td style="font-size:13px"><?= htmlspecialchars($cl['schedule']) ?></td>
          <td><?= htmlspecialchars($cl['room']) ?></td>
          <td><?= $cl['max_slots'] ?></td>
          <td>
            <div style="display:flex;gap:6px">
              <a href="class_edit.php?id=<?= $cl['id'] ?>" class="btn btn-ghost btn-sm">✏️ Edit</a>
              <a href="class_delete.php?id=<?= $cl['id'] ?>"
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Delete class <?= addslashes($cl['class_code']) ?>?')">
                 🗑 Delete
              </a>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty">
      <div class="ico">🏫</div>
      <p><?= $q ? 'No classes match your search.' : 'No classes yet. <a href="class_add.php" style="color:var(--accent)">Add one!</a>' ?></p>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php render_footer(); ?>

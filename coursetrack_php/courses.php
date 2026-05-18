<?php
require_once 'includes/db.php';
require_once 'includes/layout.php';
requireLogin();

$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $like = "%$q%";
    $stmt = $conn->prepare("SELECT * FROM courses WHERE course_code LIKE ? OR course_name LIKE ? ORDER BY id DESC");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $courses = $stmt->get_result();
    $stmt->close();
} else {
    $courses = $conn->query("SELECT * FROM courses ORDER BY id DESC");
}

render_header("Courses (Parent Entity)");
?>
<div style="display:flex;justify-content:flex-end;margin-bottom:16px">
  <a href="course_add.php" class="btn btn-primary">+ Add Course</a>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title">All Courses</span>
    <form method="GET" class="search-bar">
      <input type="text" name="q" class="form-control" placeholder="Search by code or name…" value="<?= htmlspecialchars($q) ?>" style="width:240px"/>
      <button type="submit" class="btn btn-ghost">🔍 Search</button>
      <?php if ($q): ?><a href="courses.php" class="btn btn-ghost">✕ Clear</a><?php endif; ?>
    </form>
  </div>

  <?php if ($q): ?>
  <div style="padding:10px 24px;font-size:13px;color:var(--muted);border-bottom:1px solid var(--border)">
    Showing <?= $courses->num_rows ?> result(s) for <strong style="color:var(--text)">"<?= htmlspecialchars($q) ?>"</strong>
  </div>
  <?php endif; ?>

  <div class="tbl-wrap">
    <?php if ($courses->num_rows > 0): ?>
    <table>
      <thead>
        <tr><th>#</th><th>Code</th><th>Course Name</th><th>Description</th><th>Units</th><th>Created</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php while ($c = $courses->fetch_assoc()): ?>
        <tr>
          <td style="color:var(--muted)"><?= $c['id'] ?></td>
          <td><span class="badge b-blue"><?= htmlspecialchars($c['course_code']) ?></span></td>
          <td><strong><?= htmlspecialchars($c['course_name']) ?></strong></td>
          <td style="color:var(--muted);max-width:240px"><?= htmlspecialchars($c['description'] ?: '—') ?></td>
          <td><?= $c['units'] ?> units</td>
          <td style="color:var(--muted);font-size:12px"><?= $c['created_at'] ?></td>
          <td>
            <div style="display:flex;gap:6px">
              <a href="course_edit.php?id=<?= $c['id'] ?>" class="btn btn-ghost btn-sm">✏️ Edit</a>
              <a href="course_delete.php?id=<?= $c['id'] ?>"
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Delete course <?= addslashes($c['course_name']) ?>? This also deletes all its classes.')">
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
      <div class="ico">📚</div>
      <p><?= $q ? 'No courses match your search.' : 'No courses yet. <a href="course_add.php" style="color:var(--accent)">Add one!</a>' ?></p>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php render_footer(); ?>

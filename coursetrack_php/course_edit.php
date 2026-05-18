<?php
require_once 'includes/db.php';
require_once 'includes/layout.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$course) {
    setFlash('error', 'Course not found.');
    header("Location: courses.php"); exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_name = $course['course_name'];
    $code  = strtoupper(trim($_POST['course_code'] ?? ''));
    $name  = trim($_POST['course_name'] ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $units = intval($_POST['units'] ?? 3);

    $upd = $conn->prepare("UPDATE courses SET course_code=?, course_name=?, description=?, units=? WHERE id=?");
    $upd->bind_param("sssii", $code, $name, $desc, $units, $id);
    $upd->execute();
    $upd->close();

    logActivity($conn, currentUser(), 'UPDATE', 'course', $id,
        "Updated course ID $id (\"$old_name\" → \"$name\"), code=$code, units=$units.");

    setFlash('success', "Course \"$name\" updated.");
    header("Location: courses.php"); exit();
}

render_header("Edit Course");
?>
<div style="display:flex;justify-content:flex-end;margin-bottom:16px">
  <a href="courses.php" class="btn btn-ghost">← Back to Courses</a>
</div>

<div class="card" style="max-width:560px">
  <div class="card-header"><span class="card-title">Edit Course Record</span></div>
  <div style="padding:28px">
    <form method="POST">
      <div class="form-group">
        <label class="form-label">Course Code *</label>
        <input type="text" name="course_code" class="form-control" value="<?= htmlspecialchars($course['course_code']) ?>" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Course Name *</label>
        <input type="text" name="course_name" class="form-control" value="<?= htmlspecialchars($course['course_name']) ?>" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($course['description'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Units *</label>
        <input type="number" name="units" class="form-control" min="1" max="9" value="<?= $course['units'] ?>" required/>
      </div>
      <div style="display:flex;gap:10px;margin-top:8px">
        <button type="submit" class="btn btn-primary">💾 Save Changes</button>
        <a href="courses.php" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php render_footer(); ?>

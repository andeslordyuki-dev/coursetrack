<?php
require_once 'includes/db.php';
require_once 'includes/layout.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT cl.*, co.course_name FROM classes cl JOIN courses co ON cl.course_id=co.id WHERE cl.id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$cls = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$cls) {
    setFlash('error', 'Class not found.');
    header("Location: classes.php"); exit();
}

$courses = $conn->query("SELECT * FROM courses ORDER BY course_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_code   = $cls['class_code'];
    $course_id  = intval($_POST['course_id'] ?? 0);
    $class_code = strtoupper(trim($_POST['class_code'] ?? ''));
    $instructor = trim($_POST['instructor'] ?? '');
    $schedule   = trim($_POST['schedule'] ?? '');
    $room       = trim($_POST['room'] ?? '');
    $max_slots  = intval($_POST['max_slots'] ?? 40);

    $upd = $conn->prepare("UPDATE classes SET course_id=?, class_code=?, instructor=?, schedule=?, room=?, max_slots=? WHERE id=?");
    $upd->bind_param("issssii", $course_id, $class_code, $instructor, $schedule, $room, $max_slots, $id);
    $upd->execute();
    $upd->close();

    $cname_row = $conn->query("SELECT course_name FROM courses WHERE id=$course_id")->fetch_row();
    $cname = $cname_row ? $cname_row[0] : 'Unknown';

    logActivity($conn, currentUser(), 'UPDATE', 'class', $id,
        "Updated class ID $id (\"$old_code\" => \"$class_code\") under \"$cname\" - Instructor: $instructor, Schedule: $schedule, Room: $room.");

    setFlash('success', "Class \"$class_code\" updated.");
    header("Location: classes.php"); exit();
}

render_header("Edit Class");
?>
<div style="display:flex;justify-content:flex-end;margin-bottom:16px">
  <a href="classes.php" class="btn btn-ghost">← Back to Classes</a>
</div>

<div class="card" style="max-width:580px">
  <div class="card-header"><span class="card-title">Edit Class Record</span></div>
  <div style="padding:28px">
    <form method="POST">
      <div class="form-group">
        <label class="form-label">Parent Course *</label>
        <select name="course_id" class="form-control" required>
          <option value="">— Select a course —</option>
          <?php while ($co = $courses->fetch_assoc()): ?>
          <option value="<?= $co['id'] ?>" <?= $co['id']==$cls['course_id']?'selected':'' ?>>
            <?= htmlspecialchars($co['course_code']) ?> - <?= htmlspecialchars($co['course_name']) ?>
          </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Class Code *</label>
        <input type="text" name="class_code" class="form-control" value="<?= htmlspecialchars($cls['class_code']) ?>" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Instructor *</label>
        <input type="text" name="instructor" class="form-control" value="<?= htmlspecialchars($cls['instructor']) ?>" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Schedule *</label>
        <input type="text" name="schedule" class="form-control" value="<?= htmlspecialchars($cls['schedule']) ?>" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Room *</label>
        <input type="text" name="room" class="form-control" value="<?= htmlspecialchars($cls['room']) ?>" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Max Slots</label>
        <input type="number" name="max_slots" class="form-control" min="1" max="999" value="<?= $cls['max_slots'] ?>" required/>
      </div>
      <div style="display:flex;gap:10px;margin-top:8px">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="classes.php" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php render_footer(); ?>

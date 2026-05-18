<?php
require_once 'includes/db.php';
require_once 'includes/layout.php';
requireLogin();

$courses = $conn->query("SELECT * FROM courses ORDER BY course_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id  = intval($_POST['course_id'] ?? 0);
    $class_code = strtoupper(trim($_POST['class_code'] ?? ''));
    $instructor = trim($_POST['instructor'] ?? '');
    $schedule   = trim($_POST['schedule'] ?? '');
    $room       = trim($_POST['room'] ?? '');
    $max_slots  = intval($_POST['max_slots'] ?? 40);

    $chk = $conn->prepare("SELECT id FROM classes WHERE class_code = ?");
    $chk->bind_param("s", $class_code);
    $chk->execute();
    $chk->store_result();

    if ($chk->num_rows > 0) {
        $chk->close();
        setFlash('error', "Class code \"$class_code\" already exists.");
    } else {
        $chk->close();
        $stmt = $conn->prepare("INSERT INTO classes (course_id,class_code,instructor,schedule,room,max_slots) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("issssi", $course_id, $class_code, $instructor, $schedule, $room, $max_slots);
        $stmt->execute();
        $new_id = $stmt->insert_id;
        $stmt->close();

        $cname = $conn->query("SELECT course_name FROM courses WHERE id=$course_id")->fetch_row()[0];

        logActivity($conn, currentUser(), 'CREATE', 'class', $new_id,
            "Added class \"$class_code\" under \"$cname\" – Instructor: $instructor, Schedule: $schedule, Room: $room.");

        setFlash('success', "Class \"$class_code\" added successfully.");
        header("Location: classes.php"); exit();
    }
}

render_header("Add Class");
?>
<div style="display:flex;justify-content:flex-end;margin-bottom:16px">
  <a href="classes.php" class="btn btn-ghost">← Back to Classes</a>
</div>

<div class="card" style="max-width:580px">
  <div class="card-header"><span class="card-title">Add Class Record</span></div>
  <div style="padding:28px">
    <form method="POST">
      <div class="form-group">
        <label class="form-label">Parent Course *</label>
        <select name="course_id" class="form-control" required>
          <option value="">— Select a course —</option>
          <?php $courses->data_seek(0); while ($co = $courses->fetch_assoc()): ?>
          <option value="<?= $co['id'] ?>"><?= htmlspecialchars($co['course_code']) ?> – <?= htmlspecialchars($co['course_name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Class Code *</label>
        <input type="text" name="class_code" class="form-control" placeholder="e.g. UCOS1-1, CS101-A" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Instructor *</label>
        <input type="text" name="instructor" class="form-control" placeholder="e.g. Dr. Juan dela Cruz" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Schedule *</label>
        <input type="text" name="schedule" class="form-control" placeholder="e.g. MWF 8:00AM – 9:30AM" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Room *</label>
        <input type="text" name="room" class="form-control" placeholder="e.g. Room 201, CCS Building" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Max Slots</label>
        <input type="number" name="max_slots" class="form-control" min="1" max="999" value="40" required/>
      </div>
      <div style="display:flex;gap:10px;margin-top:8px">
        <button type="submit" class="btn btn-primary">+ Add Class</button>
        <a href="classes.php" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php render_footer(); ?>

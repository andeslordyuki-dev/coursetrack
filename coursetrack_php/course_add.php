<?php
require_once 'includes/db.php';
require_once 'includes/layout.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code  = strtoupper(trim($_POST['course_code'] ?? ''));
    $name  = trim($_POST['course_name'] ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $units = intval($_POST['units'] ?? 3);

    // Check duplicate code
    $chk = $conn->prepare("SELECT id FROM courses WHERE course_code = ?");
    $chk->bind_param("s", $code);
    $chk->execute();
    $chk->store_result();

    if ($chk->num_rows > 0) {
        $chk->close();
        setFlash('error', "Course code \"$code\" already exists.");
    } else {
        $chk->close();
        $stmt = $conn->prepare("INSERT INTO courses (course_code, course_name, description, units) VALUES (?,?,?,?)");
        $stmt->bind_param("sssi", $code, $name, $desc, $units);
        $stmt->execute();
        $new_id = $stmt->insert_id;
        $stmt->close();

        logActivity($conn, currentUser(), 'CREATE', 'course', $new_id,
            "Added course \"$code - $name\" ($units units).");

        setFlash('success', "Course \"$name\" added successfully.");
        header("Location: courses.php"); exit();
    }
}

render_header("Add Course");
?>
<div style="display:flex;justify-content:flex-end;margin-bottom:16px">
  <a href="courses.php" class="btn btn-ghost">← Back to Courses</a>
</div>

<div class="card" style="max-width:560px">
  <div class="card-header"><span class="card-title">Add Course Record</span></div>
  <div style="padding:28px">
    <form method="POST">
      <div class="form-group">
        <label class="form-label">Course Code *</label>
        <input type="text" name="course_code" class="form-control" placeholder="e.g. CS101, UCOS1" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Course Name *</label>
        <input type="text" name="course_name" class="form-control" placeholder="e.g. Understanding The Self" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3" placeholder="Brief description (optional)"></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Units *</label>
        <input type="number" name="units" class="form-control" min="1" max="9" value="3" required/>
      </div>
      <div style="display:flex;gap:10px;margin-top:8px">
        <button type="submit" class="btn btn-primary">+ Add Course</button>
        <a href="courses.php" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php render_footer(); ?>

<?php
// ============================================
// includes/section_app_form.php
// Add / Edit a student application
// ============================================

require_once __DIR__ . '/db.php';

$db     = getDB();
$isEdit = ($section === 'edit_application');
$app    = [];
$errors = [];

if ($isEdit) {
    $editId = (int)($_GET['id'] ?? 0);
    if ($editId < 1) {
        header('Location: index.php?page=dashboard&section=applications');
        exit;
    }
    $stmt = $db->prepare('SELECT * FROM student_applications WHERE id=? LIMIT 1');
    $stmt->execute([$editId]);
    $app = $stmt->fetch();
    if (!$app) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Application not found.'];
        header('Location: index.php?page=dashboard&section=applications');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email']     ?? '');
    $course    = trim($_POST['course']    ?? '');
    $message   = trim($_POST['message']  ?? '');
    $status    = $_POST['status'] ?? 'Pending';

    if ($full_name === '') $errors[] = 'Full name is required.';
    if ($email === '')     $errors[] = 'Email is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if ($course === '')    $errors[] = 'Course is required.';
    if (!in_array($status, ['Pending','Approved','Declined'])) $status = 'Pending';

    // Duplicate email check (exclude current record on edit)
    if (empty($errors) && $email !== '') {
        $dupSql    = 'SELECT id FROM student_applications WHERE email = ?';
        $dupParams = [$email];
        if ($isEdit) {
            $dupSql    .= ' AND id != ?';
            $dupParams[] = $editId;
        }
        $dupStmt = $db->prepare($dupSql);
        $dupStmt->execute($dupParams);
        if ($dupStmt->fetch()) {
            $errors[] = 'An application with this email address already exists.';
        }
    }

    if (empty($errors)) {
        if ($isEdit) {
            $stmt = $db->prepare('UPDATE student_applications SET full_name=?,email=?,course=?,message=?,status=? WHERE id=?');
            $stmt->execute([$full_name, $email, $course, $message, $status, $editId]);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Application updated successfully.'];
        } else {
            $stmt = $db->prepare('INSERT INTO student_applications (full_name,email,course,message,status) VALUES (?,?,?,?,?)');
            $stmt->execute([$full_name, $email, $course, $message, $status]);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'New application added successfully.'];
        }
        header('Location: index.php?page=dashboard&section=applications');
        exit;
    }

    $app = compact('full_name','email','course','message','status');
}
?>

<div class="breadcrumb">
    <a href="index.php?page=dashboard&section=applications">Student Applications</a>
    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
    <span class="active"><?= $isEdit ? 'Edit Application' : 'New Application' ?></span>
</div>

<h1 class="page-title"><?= $isEdit ? 'Edit Application' : 'Add New Application' ?></h1>

<?php if (!empty($errors)): ?>
    <div class="flash flash-error">
        <?php foreach ($errors as $e): ?>
            <div>✗ <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card" style="max-width:720px">
    <div class="card-header">
        <span class="card-title"><?= $isEdit ? '✏️ Edit Student Application' : '✨ New Student Application' ?></span>
        <a href="index.php?page=dashboard&section=applications" class="back-link">← Back</a>
    </div>
    <div class="card-body">
        <form method="POST" action="index.php?page=dashboard&section=<?= $isEdit ? "edit_application&id=$editId" : 'new_application' ?>">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name <span class="req">*</span></label>
                    <input type="text" name="full_name" placeholder="e.g. John Smith"
                           value="<?= htmlspecialchars($app['full_name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Email Address <span class="req">*</span></label>
                    <input type="email" name="email" placeholder="student@email.com"
                           value="<?= htmlspecialchars($app['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Course <span class="req">*</span></label>
                    <select name="course">
                        <?php
                        $courses = ['Web Development','UI/UX Design','Graphic Design','Digital Marketing','Mobile Development','Data Science'];
                        // FIX: If existing record has a course not in the list, add it so it shows correctly
                        $currentCourse = $app['course'] ?? '';
                        if ($currentCourse !== '' && !in_array($currentCourse, $courses)) {
                            $courses[] = $currentCourse;
                        }
                        foreach ($courses as $c):
                            $sel = ($currentCourse === $c) ? 'selected' : '';
                        ?>
                            <option value="<?= htmlspecialchars($c) ?>" <?= $sel ?>><?= htmlspecialchars($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <?php foreach (['Pending','Approved','Declined'] as $s): ?>
                            <option value="<?= $s ?>" <?= (($app['status'] ?? 'Pending') === $s) ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group full">
                    <label>Message / Note</label>
                    <textarea name="message" placeholder="Student's message or additional notes…"><?= htmlspecialchars($app['message'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-save">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <?= $isEdit ? 'Update Application' : 'Save Application' ?>
                </button>
                <a href="index.php?page=dashboard&section=applications" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>

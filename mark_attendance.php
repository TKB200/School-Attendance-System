<?php
require_once 'includes/db_config.php';

$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $attendance_data = $_POST['attendance'];
    $date = $_POST['date'];
    try {
        
        $pdo->beginTransaction();
        foreach ($attendance_data as $student_id => $status) {
            $stmt = $pdo->prepare("INSERT INTO attendance (student_id, date, status) 
                                 VALUES (?, ?, ?) 
                                 ON DUPLICATE KEY UPDATE status = VALUES(status)");
            $stmt->execute([$student_id, $date, $status]);
        }
        $pdo->commit();
        $message = "Attendance saved successfully for $date!";
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "Error: " . $e->getMessage();
    }
}

// Fetch students and their attendance status for the selected date
$stmt = $pdo->prepare("
    SELECT s.*, a.status 
    FROM students s 
    LEFT JOIN attendance a ON s.id = a.student_id AND a.date = ? 
    ORDER BY s.grade, s.name
");
$stmt->execute([$date]);
$students = $stmt->fetchAll();

include 'includes/header.php';

?>

<div class="animate-fade">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Mark Attendance</h1>
        <div class="form-group" style="margin-bottom: 0; width: 250px;">
            <input type="date" id="datePicker" value="<?php echo $date; ?>" onchange="changeDate(this.value)">
        </div>
    </div>

    <?php if ($message): ?>
        <div class="card" style="margin-bottom: 1rem; border-color: var(--success); padding: 1rem;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="date" value="<?php echo $date; ?>">
        <div class="card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Roll No</th>
                            <th>Name</th>
                            <th>Grade</th>
                            <th style="text-align: center;">Present</th>
                            <th style="text-align: center;">Absent</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr><td colspan="5" style="text-align: center;">No students found. Please add students first.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($students as $s): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($s['roll_number']); ?></td>
                            <td><?php echo htmlspecialchars($s['name']); ?></td>
                            <td><?php echo htmlspecialchars($s['grade']); ?></td>
                            <td style="text-align: center;">
                                <input type="radio" name="attendance[<?php echo $s['id']; ?>]" value="Present" 
                                    <?php echo ($s['status'] == 'Present' || !$s['status']) ? 'checked' : ''; ?> 
                                    style="width: 20px; height: 20px; cursor: pointer;">
                            </td>
                            <td style="text-align: center;">
                                <input type="radio" name="attendance[<?php echo $s['id']; ?>]" value="Absent" 
                                    <?php echo ($s['status'] == 'Absent') ? 'checked' : ''; ?> 
                                    style="width: 20px; height: 20px; cursor: pointer;">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if (!empty($students)): ?>
            <div style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Attendance
                </button>
            </div>
            <?php endif; ?>
        </div>
    </form>
</div>

<script>
function changeDate(date) {
    window.location.href = 'mark_attendance.php?date=' + date;
}
</script>

<?php include 'includes/footer.php'; ?>


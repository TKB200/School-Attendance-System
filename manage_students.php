<?php
require_once 'includes/db_config.php';

$message = '';

// Handle Add/Update Student
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $roll = $_POST['roll_number'];
    $grade = $_POST['grade'];
    $id = isset($_POST['id']) ? $_POST['id'] : null;

    try {
        if ($id) {
            // Update
            $stmt = $pdo->prepare("UPDATE students SET name = ?, roll_number = ?, grade = ? WHERE id = ?");
            $stmt->execute([$name, $roll, $grade, $id]);
            $message = "Student updated successfully!";
        } else {
            // Add
            $stmt = $pdo->prepare("INSERT INTO students (name, roll_number, grade) VALUES (?, ?, ?)");
            $stmt->execute([$name, $roll, $grade]);
            $message = "Student added successfully!";
        }
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_students.php");
    exit;
}

// Get all students
$students = $pdo->query("SELECT * FROM students ORDER BY grade, name")->fetchAll();

include 'includes/header.php';
?>

<div class="animate-fade">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Student Management</h1>
        <button class="btn btn-primary" onclick="toggleForm()">
            <i class="fas fa-plus"></i> Add New Student
        </button>
    </div>

    <?php if ($message): ?>
        <div class="card" style="margin-bottom: 1rem; border-color: var(--success); padding: 1rem;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <!-- Modal-like Form (Simple toggle) -->
    <div id="studentForm" class="card" style="display: none; margin-bottom: 2rem;">
        <h2 id="formTitle">Add New Student</h2>
        <form action="manage_students.php" method="POST" style="margin-top: 1rem;">
            <input type="hidden" name="id" id="studentId">
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" id="studentName" required>
                </div>
                <div class="form-group">
                    <label>Roll Number</label>
                    <input type="text" name="roll_number" id="studentRoll" required>
                </div>
                <div class="form-group">
                    <label>Grade/Class</label>
                    <input type="text" name="grade" id="studentGrade" required>
                </div>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Save Student</button>
                <button type="button" class="btn" style="background: rgba(255,255,255,0.1);"
                    onclick="toggleForm()">Cancel</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Roll No</th>
                        <th>Name</th>
                        <th>Grade</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">No students found.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($students as $s): ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($s['roll_number']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($s['name']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($s['grade']); ?>
                            </td>
                            <td>
                                <button class="btn" onclick="editStudent(<?php echo htmlspecialchars(json_encode($s)); ?>)"
                                    style="background: rgba(99, 102, 241, 0.1); color: var(--primary);">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="manage_students.php?delete=<?php echo $s['id']; ?>" class="btn"
                                    onclick="return confirm('Are you sure?')"
                                    style="background: rgba(244, 63, 94, 0.1); color: var(--danger);">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function toggleForm() {
        const form = document.getElementById('studentForm');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
        if (form.style.display === 'none') {
            document.getElementById('studentId').value = '';
            document.getElementById('formTitle').innerText = 'Add New Student';
            document.querySelector('form').reset();
        }
    }

    function editStudent(student) {
        document.getElementById('studentId').value = student.id;
        document.getElementById('studentName').value = student.name;
        document.getElementById('studentRoll').value = student.roll_number;
        document.getElementById('studentGrade').value = student.grade;
        document.getElementById('formTitle').innerText = 'Edit Student';
        document.getElementById('studentForm').style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
</script>

<?php include 'includes/footer.php'; ?>
<?php
require_once 'includes/db_config.php';

// Quick stats
$totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$todayDate = date('Y-m-d');
$todayPresent = $pdo->query("SELECT COUNT(*) FROM attendance WHERE date = '$todayDate' AND status = 'Present'")->fetchColumn();
$todayAbsent = $pdo->query("SELECT COUNT(*) FROM attendance WHERE date = '$todayDate' AND status = 'Absent'")->fetchColumn();

// Recent activity
$recentAttendance = $pdo->query("
    SELECT s.name, a.status, a.date 
    FROM attendance a 
    JOIN students s ON a.student_id = s.id 
    ORDER BY a.id DESC LIMIT 5
")->fetchAll();

include 'includes/header.php';
?>

<div class="animate-fade">
    <div style="margin-bottom: 2rem;">
        <h1>Dashboard</h1>
        <p style="color: var(--text-muted);">Welcome back! Here's the attendance overview for today.</p>
    </div>

    <!-- Stats Grid -->
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div class="card" style="border-left: 4px solid var(--primary);">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <h3 style="color: var(--text-muted); font-size: 0.9rem;">Total Students</h3>
                    <div style="font-size: 2.5rem; font-weight: 700; margin-top: 0.5rem;">
                        <?php echo $totalStudents; ?>
                    </div>
                </div>
                <div
                    style="background: rgba(99, 102, 241, 0.1); padding: 15px; border-radius: 12px; color: var(--primary);">
                    <i class="fas fa-users fa-2x"></i>
                </div>
            </div>
        </div>

        <div class="card" style="border-left: 4px solid var(--success);">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <h3 style="color: var(--text-muted); font-size: 0.9rem;">Present Today</h3>
                    <div style="font-size: 2.5rem; font-weight: 700; margin-top: 0.5rem; color: var(--success);">
                        <?php echo $todayPresent; ?>
                    </div>
                </div>
                <div
                    style="background: rgba(16, 185, 129, 0.1); padding: 15px; border-radius: 12px; color: var(--success);">
                    <i class="fas fa-user-check fa-2x"></i>
                </div>
            </div>
        </div>

        <div class="card" style="border-left: 4px solid var(--danger);">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <h3 style="color: var(--text-muted); font-size: 0.9rem;">Absent Today</h3>
                    <div style="font-size: 2.5rem; font-weight: 700; margin-top: 0.5rem; color: var(--danger);">
                        <?php echo $todayAbsent; ?>
                    </div>
                </div>
                <div
                    style="background: rgba(244, 63, 94, 0.1); padding: 15px; border-radius: 12px; color: var(--danger);">
                    <i class="fas fa-user-times fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        <!-- Recent Logs -->
        <div class="card">
            <h2 style="margin-bottom: 1.5rem;">Recent Attendance Logs</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentAttendance as $log): ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($log['name']); ?>
                                </td>
                                <td>
                                    <span class="status-badge <?php echo strtolower($log['status']); ?>">
                                        <?php echo $log['status']; ?>
                                    </span>
                                </td>
                                <td style="color: var(--text-muted);">
                                    <?php echo $log['date']; ?>
                                </td>
                            </tr>
                        <?php endforeach;
                        if (empty($recentAttendance))
                            echo "<tr><td colspan='3'>No recent logs</td></tr>"; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <h2 style="margin-bottom: 1.5rem;">Quick Actions</h2>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <a href="mark_attendance.php" class="btn btn-primary" style="justify-content: center;">
                    <i class="fas fa-calendar-check"></i> Mark Today's Attendance
                </a>
                <a href="manage_students.php" class="btn"
                    style="background: rgba(255,255,255,0.05); color: var(--text-main); justify-content: center;">
                    <i class="fas fa-user-plus"></i> Add New Student
                </a>
                <a href="view_history.php" class="btn"
                    style="background: rgba(255,255,255,0.05); color: var(--text-main); justify-content: center;">
                    <i class="fas fa-file-invoice"></i> View Monthly Reports
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
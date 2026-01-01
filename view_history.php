<?php
require_once 'includes/db_config.php';

$currentMonth = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
$daysInMonth = date('t', strtotime($currentMonth . '-01'));

// Get monthly summary for each student
$stmt = $pdo->prepare("
    SELECT 
        s.id, 
        s.name, 
        s.roll_number, 
        s.grade,
        SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as present_count,
        SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) as absent_count
    FROM students s
    LEFT JOIN attendance a ON s.id = a.student_id AND DATE_FORMAT(a.date, '%Y-%m') = ?
    GROUP BY s.id
    ORDER BY s.grade, s.name
");
$stmt->execute([$currentMonth]);
$summaries = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="animate-fade">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Monthly Attendance Summary</h1>
        <div class="form-group" style="margin-bottom: 0; width: 250px;">
            <input type="month" id="monthPicker" value="<?php echo $currentMonth; ?>"
                onchange="changeMonth(this.value)">
        </div>
    </div>

    <div class="card">
        <h2 style="margin-bottom: 1.5rem; color: var(--accent);">
            Summary for
            <?php echo date('F Y', strtotime($currentMonth . '-01')); ?>
        </h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Roll No</th>
                        <th>Name</th>
                        <th>Grade</th>
                        <th>Total Days</th>
                        <th style="color: var(--success);">Present</th>
                        <th style="color: var(--danger);">Absent</th>
                        <th>Attendance %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($summaries)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No attendance records found for this month.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($summaries as $row): ?>
                        <?php
                        $totalMarked = $row['present_count'] + $row['absent_count'];
                        $percentage = $totalMarked > 0 ? round(($row['present_count'] / $totalMarked) * 100, 1) : 0;
                        $percentageColor = $percentage >= 75 ? 'var(--success)' : ($percentage >= 50 ? '#fbbf24' : 'var(--danger)');
                        ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($row['roll_number']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['name']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['grade']); ?>
                            </td>
                            <td>
                                <?php echo $totalMarked; ?>
                            </td>
                            <td style="font-weight: 600;">
                                <?php echo $row['present_count']; ?>
                            </td>
                            <td style="font-weight: 600;">
                                <?php echo $row['absent_count']; ?>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div
                                        style="flex-grow: 1; height: 8px; background: rgba(255,255,255,0.1); border-radius: 4px; overflow: hidden;">
                                        <div
                                            style="width: <?php echo $percentage; ?>%; height: 100%; background: <?php echo $percentageColor; ?>;">
                                        </div>
                                    </div>
                                    <span style="font-weight: 600; min-width: 50px;">
                                        <?php echo $percentage; ?>%
                                    </span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Daily Details Breakdown (Horizontal Scrollable) -->
    <div class="card" style="margin-top: 2rem;">
        <h2 style="margin-bottom: 1.5rem;">Daily Detailed View</h2>
        <div class="table-container">
            <table style="font-size: 0.8rem; border-collapse: separate; border-spacing: 2px;">
                <thead>
                    <tr>
                        <th style="position: sticky; left: 0; background: var(--card-bg); z-index: 10;">Student</th>
                        <?php for ($d = 1; $d <= $daysInMonth; $d++): ?>
                            <th style="text-align: center; min-width: 30px;">
                                <?php echo $d; ?>
                            </th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch full local data for the detailed view
                    $stmt = $pdo->prepare("
                        SELECT student_id, DAY(date) as day, status 
                        FROM attendance 
                        WHERE DATE_FORMAT(date, '%Y-%m') = ?
                    ");
                    $stmt->execute([$currentMonth]);
                    $details = [];
                    while ($row = $stmt->fetch()) {
                        $details[$row['student_id']][$row['day']] = $row['status'];
                    }

                    foreach ($summaries as $s): ?>
                        <tr>
                            <td
                                style="position: sticky; left: 0; background: var(--card-bg); z-index: 10; font-weight: 600; white-space: nowrap; border-right: 1px solid var(--glass-border);">
                                <?php echo htmlspecialchars($s['name']); ?>
                            </td>
                            <?php for ($d = 1; $d <= $daysInMonth; $d++): ?>
                                <td style="text-align: center; padding: 5px;">
                                    <?php
                                    if (isset($details[$s['id']][$d])) {
                                        $status = $details[$s['id']][$d];
                                        if ($status == 'Present')
                                            echo '<i class="fas fa-check" style="color: var(--success);"></i>';
                                        else
                                            echo '<i class="fas fa-times" style="color: var(--danger);"></i>';
                                    } else {
                                        echo '<span style="color: rgba(255,255,255,0.05)">-</span>';
                                    }
                                    ?>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function changeMonth(month) {
        window.location.href = 'view_history.php?month=' + month;
    }
</script>

<?php include 'includes/footer.php'; ?>
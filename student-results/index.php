<?php
$title = "Class Results";
include "header.php";

// 1. Array: 6 students aur unke scores (name => score)
$students = [
    "Aisha"  => 92,
    "Bilal"  => 78,
    "Sara"   => 65,
    "Hamza"  => 54,
    "Maryam" => 85,
    "Usman"  => 40,
];

// 2. Function: score ko grade mein badalta hai
function getGrade($score) {
    if ($score >= 90) { return "A+"; }
    if ($score >= 80) { return "A"; }
    if ($score >= 70) { return "B"; }
    if ($score >= 60) { return "C"; }
    if ($score >= 50) { return "D"; }
    return "F";
}

// 3. Function: grade ke hisaab se CSS class (colour ke liye)
function gradeClass($grade) {
    if ($grade === "A+" || $grade === "A") { return "good"; }
    if ($grade === "B" || $grade === "C")  { return "okay"; }
    return "low";
}

// 4. Class average, sabse zyada aur sabse kam score
$average = array_sum($students) / count($students);
$highest = max($students);
$lowest  = min($students);
?>

<h2>Class Summary</h2>

<div class="stats">
    <div class="stat">
        <span class="stat-number"><?= number_format($average, 1) ?></span>
        <span class="stat-label">Class Average</span>
    </div>
    <div class="stat">
        <span class="stat-number"><?= $highest ?></span>
        <span class="stat-label">Highest Score</span>
    </div>
    <div class="stat">
        <span class="stat-number"><?= $lowest ?></span>
        <span class="stat-label">Lowest Score</span>
    </div>
</div>

<h2>Results Table</h2>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Score</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php $number = 1; ?>
            <?php foreach ($students as $name => $score): ?>
                <?php $grade = getGrade($score); ?>
                <tr>
                    <td><?= $number ?></td>
                    <td><?= $name ?></td>
                    <td><?= $score ?></td>
                    <td><span class="badge <?= gradeClass($grade) ?>"><?= $grade ?></span></td>
                </tr>
                <?php $number++; ?>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">Class Average</td>
                <td><?= number_format($average, 1) ?></td>
                <td>
                    <?php $avgGrade = getGrade($average); ?>
                    <span class="badge <?= gradeClass($avgGrade) ?>"><?= $avgGrade ?></span>
                </td>
            </tr>
        </tfoot>
    </table>
</div>

<?php include "footer.php"; ?>
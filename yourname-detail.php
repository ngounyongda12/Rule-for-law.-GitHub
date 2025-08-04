<?php
include 'db.php';

function getStudentDetails($conn, $id) {
    $sql = "SELECT s.*, 
                   u.university_name, 
                   f.faculty_name, 
                   p.province_name
            FROM student s
            JOIN university u ON s.stu_university_id = u.university_id
            JOIN faculty f ON s.stu_faculty_id = f.faculty_id
            JOIN province p ON s.stu_province_id = p.province_id
            WHERE s.student_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

$student = null;
if (isset($_GET['id'])) {
    $student = getStudentDetails($conn, $_GET['id']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Detail</title>
</head>
<body>
    <?php if (!empty($student)) { ?>
        <h2>Student Name: <?= htmlspecialchars($student['student_name']) ?></h2>
        <h3>Details</h3>
        <table border="1" cellpadding="5">
            <tr><td>University Name</td><td><?= $student['university_name'] ?></td></tr>
            <tr><td>Faculty Name</td><td><?= $student['faculty_name'] ?></td></tr>
            <tr><td>Address</td><td><?= $student['province_name'] ?></td></tr>
        </table>
    <?php } else { ?>
        <p>Student not found.</p>
    <?php } ?>
    <br><a href="index.php">Back to list</a>
</body>
</html>
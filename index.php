<?php
include 'db.php';
$result = $conn->query("SELECT * FROM student");
?>

<!DOCTYPE html>
<html>
<head>
    <title>List of Students</title>
</head>
<body>
    <h2>List of Students</h2>
   <table border="1" cellpadding="5">
    <tr>
        <th>Student ID</th><th>Student Name</th><th>Gender</th><th>Options</th>
    </tr>
    <tr>
        <td colspan="4" style="text-align:center;">
            <a href="add.php">Add a student</a>
        </td>
    </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><a href="yourname-detail.php?id=<?= $row['student_id'] ?>"><?= $row['student_id'] ?></a></td>
        <td><?= $row['student_name'] ?></td>
        <td><?= $row['gender'] ?></td>
        <td>
            <a href="update.php?id=<?= $row['student_id'] ?>">Update</a> |
            <a href="delete.php?id=<?= $row['student_id'] ?>" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
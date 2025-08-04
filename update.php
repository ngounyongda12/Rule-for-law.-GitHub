<?php
include 'db.php';

$universities = $conn->query("SELECT * FROM university");
$faculties = $conn->query("SELECT * FROM faculty");
$provinces = $conn->query("SELECT * FROM province");

$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['student_id'];
    $name = $_POST['student_name'];
    $gender = $_POST['gender'];
    $univ = $_POST['stu_university_id'];
    $faculty = $_POST['stu_faculty_id'];
    $province = $_POST['stu_province_id'];

    $stmt = $conn->prepare("INSERT INTO student (student_id, student_name, gender, stu_university_id, stu_faculty_id, stu_province_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issiii", $id, $name, $gender, $univ, $faculty, $province);

    if ($stmt->execute()) {
        $success = "✅ Successfully added a new student.";
    } else {
        $success = "❌ Failed to add student: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <style>
        .success-box {
            color: green;
            font-weight: bold;
            animation: jump 0.8s ease;
            margin-bottom: 10px;
        }

        @keyframes jump {
            0% { transform: translateY(0); opacity: 0; }
            50% { transform: translateY(-15px); opacity: 1; }
            100% { transform: translateY(0); }
        }

        .back-button {
            display: inline-block;
            margin-top: 15px;
            background-color: #eee;
            padding: 6px 12px;
            text-decoration: none;
            border: 1px solid #999;
            border-radius: 4px;
            color: #000;
        }

        .back-button:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>
    <h3>Srudent From for Update</h3>

    <?php if ($success): ?>
        <div class="success-box"><?= $success ?></div>
    <?php endif; ?>

    <form method="post">
        <table border="1" cellpadding="5">
            <tr>
                <td><strong>Student ID</strong></td>
                <td><input type="number" name="student_id" required></td>
            </tr>
            <tr>
                <td><strong>Student Name</strong></td>
                <td><input type="text" name="student_name" required></td>
            </tr>
            <tr>
                <td><strong>Gender</strong></td>
                <td>
                    <select name="gender" required>
                        <option value="">-- Select --</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><strong>University Name</strong></td>
                <td>
                    <select name="stu_university_id" required>
                        <?php while($u = $universities->fetch_assoc()): ?>
                            <option value="<?= $u['university_id'] ?>"><?= $u['university_name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><strong>Faculty Name</strong></td>
                <td>
                    <select name="stu_faculty_id" required>
                        <?php while($f = $faculties->fetch_assoc()): ?>
                            <option value="<?= $f['faculty_id'] ?>"><?= $f['faculty_name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><strong>Address</strong></td>
                <td>
                    <select name="stu_province_id" required>
                        <?php while($p = $provinces->fetch_assoc()): ?>
                            <option value="<?= $p['province_id'] ?>"><?= $p['province_name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center"><input type="submit" value="Update"></td>
            </tr>
        </table>
    </form>

    <a href="index.php" class="back-button">← Back to List</a>
</body>
</html>

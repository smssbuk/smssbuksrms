<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$fullname = htmlspecialchars($_SESSION['fullname']); // Secure output

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$student = null;

if ($id > 0) {
    $sql = "SELECT * FROM studentdata WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
}

if (!$student) {
    die("Student not found");
}

// Update
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $class = $_POST['class'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];

    $sql = "UPDATE studentdata SET name=?, class=?, age=?, gender=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisi", $name, $class, $age, $gender, $id);
    if ($stmt->execute()) {
        echo "<script>alert('Student updated successfully'); window.location.href='student_details.php?id=$id';</script>";
    }
}

// Delete
if (isset($_POST['delete'])) {
    $sql = "DELETE FROM studentdata WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "<script>alert('Student deleted successfully'); window.location.href='search.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($student['name']) ?> - <?= htmlspecialchars($student['class']) ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #f0f4f8, #dbeafe);
            margin: 0; padding: 0;
        }
        .profile-container {
            max-width: 750px;
            margin: 50px auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            padding: 20px;
            animation: fadeIn 1s ease-in-out;
        }
        .header {
            text-align: center;
            background: #004080;
            color: white;
            padding: 20px;
            font-size: 22px;
            font-weight: bold;
            border-radius: 15px 15px 0 0;
        }
        .profile-pic {
            width: 120px;
            height: 120px;
            background: #fff url('logo.png') center/contain no-repeat;
            border-radius: 50%;
            margin: -50px auto 15px;
            display: block;
            border: 5px solid #004080;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .student-title {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #004080;
        }
        .details {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .input-row {
            display: flex;
            justify-content: space-between;
            gap: 30px;
        }
        .input-row div {
            flex: 1;
        }
        label {
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }
        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 15px;
        }
        .btn-group {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }
        .btn {
            flex: 1;
            margin: 0 5px;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .update {
            background: #007bff;
            color: white;
        }
        .update:hover {
            background: #0056b3;
        }
        .delete {
            background: #dc3545;
            color: white;
        }
        .delete:hover {
            background: #a71d2a;
        }
        @keyframes fadeIn {
            0% {opacity: 0; transform: translateY(-20px);}
            100% {opacity: 1; transform: translateY(0);}
        }
        @media (max-width: 600px) {
            .input-row {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
<div class="profile-container">
    <div class="header">Student Profile</div>
    <div class="profile-pic"></div>
    <div class="student-title"><?= htmlspecialchars($student['name']) ?> - <?= htmlspecialchars($student['class']) ?></div>
    <form method="POST" class="details">
        <div class="input-row">
            <div>
                <label>Name:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
            </div>
            <div>
                <label>Age:</label>
                <input type="number" name="age" value="<?= htmlspecialchars($student['age']) ?>" required>
            </div>
        </div>
        <div class="input-row">
            <div>
                <label>Class:</label>
                <select name="class" required>
                    <option <?= $student['class'] == 'JSS One' ? 'selected' : '' ?>>JSS One</option>
                    <option <?= $student['class'] == 'JSS Two' ? 'selected' : '' ?>>JSS Two</option>
                    <option <?= $student['class'] == 'JSS Three' ? 'selected' : '' ?>>JSS Three</option>
                    <option <?= $student['class'] == 'SS One' ? 'selected' : '' ?>>SS One</option>
                    <option <?= $student['class'] == 'SS Two' ? 'selected' : '' ?>>SS Two</option>
                    <option <?= $student['class'] == 'SS Three' ? 'selected' : '' ?>>SS Three</option>
                </select>
            </div>
            <div>
                <label>Gender:</label>
                <select name="gender" required>
                    <option <?= $student['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option <?= $student['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
        </div>
        <div class="btn-group">
            <button type="submit" name="update" class="btn update">Update Record</button>
            <button type="submit" name="delete" class="btn delete" onclick="return confirm('Are you sure you want to delete this student?');">Delete Student</button>
        </div>
    </form>
</div>
</body>
</html>

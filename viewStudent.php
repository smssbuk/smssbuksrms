<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student";

$conn = new mysqli($servername, $username, $password, $dbname);


session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "student");
$fullname = htmlspecialchars($_SESSION['fullname']); // Secure output



if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid student ID.");
}

$id = intval($_GET['id']);

// Fetch student details
$sql = "SELECT * FROM studentdata WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Student not found.");
}

$student = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
    <style>
        body {font-family: Arial; background: #f4f4f4; padding: 20px;}
        .container {width: 500px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.2);}
        h2 {text-align: center;}
        label {font-weight: bold; display: block; margin-top: 10px;}
        input[type="text"], input[type="number"] {
            width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px;
        }
        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background: #004080;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover {background: #003366;}
        .delete-btn {background: #cc0000;}
        .delete-btn:hover {background: #990000;}
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Student Details</h2>
    <form method="POST" action="updateStudent.php">
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
        
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $student['name']; ?>" required>
        
        <label>Class:</label>
        <input type="text" name="class" value="<?php echo $student['class']; ?>" required>
        
        <label>Age:</label>
        <input type="number" name="age" value="<?php echo $student['age']; ?>" required>
        
        <label>Gender:</label>
        <input type="text" name="gender" value="<?php echo $student['gender']; ?>" required>
        
        <button type="submit" class="btn">Update Record</button>
        <a href="deleteStudent.php?id=<?php echo $student['id']; ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this student?');">Delete Student</a>
    </form>
</div>
</body>
</html>

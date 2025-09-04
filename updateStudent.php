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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $class = $_POST['class'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];

    $sql = "UPDATE studentdata SET name=?, class=?, age=?, gender=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisi", $name, $class, $age, $gender, $id);

    if ($stmt->execute()) {
        echo "<h3>Student record updated successfully!</h3>";
        echo "<a href='searchStudent.php'>Back to Search</a>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
$conn->close();
?>

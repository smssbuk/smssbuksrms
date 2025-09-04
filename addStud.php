<?php


session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "student");
$fullname = htmlspecialchars($_SESSION['fullname']); // Secure output


// Database connection details
$servername = "localhost";
$username = "root";  // default for XAMPP
$password = "";      // leave empty for default
$dbname = "student"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$class = $_POST['class'];
$age = $_POST['age'];
$gender = $_POST['gender'];

// Prepare SQL statement
$stmt = $conn->prepare("INSERT INTO studentdata (name, class, age, gender) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssis", $name, $class, $age, $gender);

// HTML starts here
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Student Registration - Staff Model Secondary School</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
    --bg:#f6f9ff; --surface:#ffffff; --accent:#335dff; --accent-2:#0ea57e;
    --text:#0f1724; --radius:10px; --shadow:0 6px 18px rgba(15,23,40,.08);
}
body {
    font-family:Inter, ui-sans-serif, system-ui;
    background:var(--bg);
    margin:0;
    text-align:center;
    color:var(--text);
}
header {
    background:linear-gradient(135deg, var(--accent), var(--accent-2));
    color:white;
    padding:20px;
    box-shadow: var(--shadow);
}
header h1 {
    font-size:32px;
    font-weight:900;
    margin:0;
}
header h2 {
    font-size:16px;
    font-weight:500;
    font-style:italic;
    color:#f0f8ff;
}
.container {
    max-width:500px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
}
.message {
    font-size:20px;
    font-weight:bold;
    color:var(--accent);
    margin-bottom:20px;
}
.buttons {
    display:flex;
    justify-content:center;
    gap:15px;
}
.btn {
    background:var(--accent);
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:var(--radius);
    font-weight:bold;
    transition:background .3s;
}
.btn:hover {
    background:var(--accent-2);
}
</style>
</head>
<body>

<header>
    <h1>STAFF MODEL SECONDARY SCHOOL</h1>
    <h2>Bayero University, Kano</h2>
</header>

<div class="container">
    <?php
    if ($stmt->execute()) {
        echo "<div class='message'><i class='fas fa-check-circle'></i> Student added successfully!</div>";
    } else {
        echo "<div class='message' style='color:red;'><i class='fas fa-times-circle'></i> Error: " . $stmt->error . "</div>";
    }
    ?>
    <div class="buttons">
        <a href="dashboard.php" class="btn"><i class="fas fa-arrow-left"></i> Go Back</a>
        <a href="addStudent.php" class="btn"><i class="fas fa-user-plus"></i> Add Another Student</a>
    </div>
</div>

</body>
</html>
<?php
// Close
$stmt->close();
$conn->close();
?>

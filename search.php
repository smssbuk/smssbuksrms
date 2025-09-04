<?php


session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "student");
$fullname = htmlspecialchars($_SESSION['fullname']); // Secure output



$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = "";
$result = null;

if (isset($_POST['search'])) {
    $name = trim($_POST['name']);

    if (!empty($name)) {
        $sql = "SELECT id, name, class, age, gender FROM studentdata WHERE name LIKE ?";
        $stmt = $conn->prepare($sql);
        $searchTerm = "%" . $name . "%";
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Student</title>
    <style>
        body {font-family: Arial, sans-serif; background: #f8f9fa; margin: 0; padding: 0;}
        h2 {text-align: center; margin-top: 20px; color: #004080;}
        form {margin: 20px auto; text-align: center;}
        input[type="text"] {
            padding: 10px; width: 250px; font-size: 16px; border: 1px solid #ccc; border-radius: 4px;
        }
        button {
            padding: 10px 20px; background: #004080; color: white; border: none; cursor: pointer; border-radius: 4px;
        }
        button:hover {background: #003366;}
        table {
            width: 80%; border-collapse: collapse; margin: 20px auto; background: white; border-radius: 8px; overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        th, td {padding: 12px; text-align: center; border-bottom: 1px solid #ddd;}
        th {background-color: #004080; color: white;}
        tr:hover {background: #f1f1f1;}
        a {color: #004080; text-decoration: none; font-weight: bold;}
        a:hover {text-decoration: underline;}
    </style>
</head>
<body>

<h2>Search Student by Name</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Enter student name" required>
    <button type="submit" name="search">Search</button>
</form>

<?php if ($result): ?>
    <table>
        <tr>
            <th>Name</th>
            <th>Class</th>
            <th>Age</th>
            <th>Gender</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td><a href='student_details.php?id=".$row["id"]."'>".$row["name"]."</a></td>
                        <td>".$row["class"]."</td>
                        <td>".$row["age"]."</td>
                        <td>".$row["gender"]."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No student found</td></tr>";
        }
        ?>
    </table>
<?php endif; ?>

</body>
</html>

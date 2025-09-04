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

// Fetch data
$sql = "SELECT id, name, class, age, gender FROM studentdata";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e3f2fd, #f9f9f9);
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            margin: 20px 0 10px 0;
            font-size: 28px;
            color: #004080;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .subtitle {
            text-align: center;
            font-size: 16px;
            margin-bottom: 10px;
            color: #555;
        }

        marquee {
            font-size: 15px;
            color: #004080;
            font-weight: bold;
            margin-bottom: 15px;
        }

        table {
            width: 85%;
            border-collapse: collapse;
            margin: 20px auto;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
            animation: fadeIn 1s ease-in-out;
        }

        th, td {
            padding: 14px;
            text-align: left; /* align names to left */
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }

        th {
            background: linear-gradient(90deg, #004080, #0066cc);
            color: white;
            cursor: pointer;
            position: relative;
            user-select: none;
            transition: background 0.3s;
        }

        th:hover {
            background: #0059b3;
        }

        th.sort-asc::after {
            content: " ▲";
            font-size: 12px;
        }
        th.sort-desc::after {
            content: " ▼";
            font-size: 12px;
        }

        tr:nth-child(even) {
            background-color: #f9fcff;
        }

        tr:hover {
            background-color: #e8f0ff;
            transition: 0.3s;
        }

        /* Animation */
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <h2>Student Records</h2>
    <p class="subtitle">📋 List of Admitted Students</p>
    <marquee behavior="scroll" direction="left">🎓 Education is the passport to the future, for tomorrow belongs to those who prepare for it today. 🎓</marquee>

    <table id="studentTable">
        <thead>
            <tr>
                <th data-type="text">Name</th>
                <th data-type="text">Class</th>
                <th data-type="number">Age</th>
                <th data-type="text">Gender</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row["name"]."</td>
                        <td>".$row["class"]."</td>
                        <td>".$row["age"]."</td>
                        <td>".$row["gender"]."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No students found</td></tr>";
        }
        $conn->close();
        ?>
        </tbody>
    </table>

    <script>
    const table = document.getElementById('studentTable');
    const headers = table.querySelectorAll('th');
    let sortDirection = {};

    headers.forEach((header, index) => {
        sortDirection[index] = true;
        header.addEventListener('click', () => {
            const rows = Array.from(table.tBodies[0].rows);
            const type = header.getAttribute('data-type');
            
            rows.sort((a, b) => {
                let valA = a.cells[index].textContent.trim();
                let valB = b.cells[index].textContent.trim();

                if (type === "number") {
                    valA = parseFloat(valA) || 0;
                    valB = parseFloat(valB) || 0;
                } else {
                    valA = valA.toLowerCase();
                    valB = valB.toLowerCase();
                }

                if (valA < valB) return sortDirection[index] ? -1 : 1;
                if (valA > valB) return sortDirection[index] ? 1 : -1;
                return 0;
            });

            headers.forEach(h => h.classList.remove('sort-asc', 'sort-desc'));

            table.tBodies[0].innerHTML = '';
            rows.forEach(row => table.tBodies[0].appendChild(row));

            sortDirection[index] = !sortDirection[index];
            header.classList.add(sortDirection[index] ? 'sort-desc' : 'sort-asc');
        });
    });
    </script>
</body>
</html>

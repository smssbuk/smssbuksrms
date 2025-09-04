<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "student");
$fullname = "fullname";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$fullname = htmlspecialchars($_SESSION['fullname']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Student - SRMS</title>
  <style>
    /* ===== GLOBAL ===== */
    * { margin:0; padding:0; box-sizing:border-box; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
    body { display:flex; min-height:100vh; background: linear-gradient(135deg, #e6f0ff, #ffffff); color:#333; }

    /* ===== SIDEBAR ===== */
    .sidebar {
      width:250px; background: linear-gradient(180deg, #003366, #0055aa); color:#fff;
      display:flex; flex-direction:column; padding:20px; box-shadow: 4px 0 12px rgba(0,0,0,0.15);
    }
    .brand { display:flex; align-items:center; margin-bottom:30px; }
    .logo { width:50px; height:50px; background:#fff; color:#003366; border-radius:50%; display:flex; justify-content:center; align-items:center; font-weight:700; margin-right:10px; }
    .sidebar h1 { font-size:18px; font-weight:700; }
    .small { font-size:12px; opacity:.9; }
    .nav { display:flex; flex-direction:column; gap:12px; }
    .nav a { text-decoration:none; color:#fff; padding:12px 15px; border-radius:8px; transition:.3s; font-size:14px; }
    .nav a:hover { background: rgba(255,255,255,.25); }

    /* ===== MAIN ===== */
    main { flex:1; padding:40px; overflow-y:auto; }
    h2 { margin-bottom:25px; font-size:26px; color:#003366; font-weight:700; text-align:center; }

    /* ===== FORM ===== */
    form {
      display:flex; flex-direction:column; gap:22px; max-width:720px; margin:auto;
      background:#fff; padding:28px; border-radius:16px; border:1px solid #e7eaf0;
      box-shadow:0 10px 30px rgba(13,38,76,0.08);
    }
    .section { border:1px solid #eef1f6; background:#f9fbff; border-radius:12px; padding:16px; display:flex; flex-direction:column; gap:12px; }
    .section h3 { font-size:18px; color:#0055aa; border-left:4px solid #0055aa; padding-left:10px; margin-bottom:4px; }

    form input, form select, form textarea {
      padding:12px; border:1px solid #cfd8e3; border-radius:8px; font-size:14px; background:#fafafa;
      transition: border-color .25s, box-shadow .25s; text-transform: uppercase; /* visual uppercase */
      width:100%;
    }
    form input:focus, form select:focus, form textarea:focus {
      border-color:#0055aa; background:#fff; outline:none; box-shadow:0 0 0 4px rgba(0,85,170,.12);
    }
    textarea { resize:vertical; min-height:70px; }

    button.primary {
      padding:14px; background: linear-gradient(90deg, #003366, #0055aa); color:#fff; border:none; border-radius:10px;
      cursor:pointer; font-size:16px; font-weight:700; letter-spacing:.4px; transition:.25s;
    }
    button.primary:hover { transform: translateY(-2px); box-shadow:0 8px 18px rgba(0,0,0,.15); background: linear-gradient(90deg, #0055aa, #0077dd); }

    /* ===== IMAGE PREVIEW (TOP) ===== */
    .img-preview {
      width:140px; height:140px; border:2px dashed #0055aa; border-radius:50%;
      display:flex; align-items:center; justify-content:center; margin:0 auto 12px auto;
      overflow:hidden; background:#f1f5fb; color:#557; font-weight:600;
      box-shadow: inset 0 2px 8px rgba(0,0,0,.05);
    }
    .img-preview img { width:100%; height:100%; object-fit:cover; }

    @media (max-width: 768px) {
      body { flex-direction:column; }
      .sidebar { width:100%; flex-direction:row; align-items:center; justify-content:space-between; padding:15px; }
      .nav { flex-direction:row; gap:10px; }
      form { width:100%; padding:16px; }
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="brand">
      <div class="logo">BUK</div>
      <div>
        <h1>Staff Model Sec. School</h1>
        <p class="small">Bayero University Kano</p>
      </div>
    </div>
    <nav class="nav">
      <a href="dashboard.php">Dashboard</a>
      <a href="view.php">View Records</a>
      <a href="logout.php">Logout</a>
    </nav>
  </div>

  <!-- Main Content -->
  <main>
    <h2>Add New Student</h2>

    <form action="addStud.php" method="POST" enctype="multipart/form-data">
      <!-- Image Upload at Top -->
      <div class="img-preview" id="imgPreview"><span>UPLOAD IMAGE</span></div>
      <input type="file" name="student_image" accept="image/*" onchange="previewImage(event)">

      <!-- Student Info -->
      <div class="section">
        <h3>Student Information</h3>
        <input name="name" type="text" placeholder="Full Name" required class="upper">
        <input name="dob" id="dob" type="date" required onchange="calculateAge()">
        <input name="age" id="age" type="number" placeholder="Age" readonly required class="upper">
        <select name="class" required class="upper">
          <option value="">Select Class</option>
          <option value="JSS1">JSS1</option>
          <option value="JSS2">JSS2</option>
          <option value="SS1">SS1</option>
          <option value="SS2">SS2</option>
        </select>

        <!-- FIXED: explicit uppercase values so submission matches our uppercase rule -->
        <select name="gender" required class="upper">
          <option value="">Select Gender</option>
          <option value="MALE">Male</option>
          <option value="FEMALE">Female</option>
        </select>

        <textarea name="address" placeholder="Residential Address" required class="upper"></textarea>
        <input name="phone" type="tel" placeholder="Phone Number" required class="upper">
      </div>

      <!-- Parent/Guardian Info -->
      <div class="section">
        <h3>Parent / Guardian Details</h3>
        <input name="parent_name" type="text" placeholder="Full Name" required class="upper">
        <input name="parent_phone" type="tel" placeholder="Phone Number" required class="upper">
        <textarea name="parent_address" placeholder="Address" required class="upper"></textarea>
      </div>

      <!-- Next of Kin -->
      <div class="section">
        <h3>Next of Kin Details</h3>
        <input name="kin_name" type="text" placeholder="Full Name" required class="upper">
        <input name="kin_phone" type="tel" placeholder="Phone Number" required class="upper">
        <textarea name="kin_address" placeholder="Address" required class="upper"></textarea>
      </div>

      <button type="submit" class="primary">Save Student</button>
    </form>
  </main>

  <script>
    // Uppercase-as-you-type for text/phone/textarea/select (values sent to PHP are already uppercase)
    document.querySelectorAll('.upper').forEach(function(field){
      // For inputs & textareas: force uppercase as user types
      if (field.tagName === 'INPUT' || field.tagName === 'TEXTAREA') {
        field.addEventListener('input', function(){
          this.value = this.value.toUpperCase();
        });
      }
      // For selects: ensure current value is uppercase on change (option values already uppercase)
      if (field.tagName === 'SELECT') {
        field.addEventListener('change', function(){
          this.value = String(this.value).toUpperCase();
        });
      }
    });

    // Auto-calc age from DOB
    function calculateAge() {
      const dobStr = document.getElementById('dob').value;
      const ageEl = document.getElementById('age');
      if (!dobStr) { ageEl.value = ''; return; }

      const today = new Date();
      const dob = new Date(dobStr);
      let age = today.getFullYear() - dob.getFullYear();
      const m = today.getMonth() - dob.getMonth();
      if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) { age--; }
      ageEl.value = age >= 0 ? age : '';
    }

    // Image preview
    function previewImage(event) {
      const preview = document.getElementById('imgPreview');
      preview.innerHTML = '';
      const img = document.createElement('img');
      img.src = URL.createObjectURL(event.target.files[0]);
      preview.appendChild(img);
    }
  </script>
</body>
</html>

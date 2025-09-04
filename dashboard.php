<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "student");
$fullname = htmlspecialchars($_SESSION['fullname']); // Secure output
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Bayero University Staff School</title>
<meta name="description" content="Student results computation system (responsive).">

<style>
  :root {
    --bg:#0b1220; --surface:#0f1830; --card:#0f1b33; --muted:#9aa7c7; --text:#eaf0fb;
    --accent:#6ea8ff; --accent-2:#3be7a1; --danger:#ff6b6b; --glass: rgba(255,255,255,.04);
    --radius:14px; --radius-sm:10px; --shadow:0 12px 40px rgba(2,8,23,.6);
    --glass-strong: rgba(255,255,255,.06);
  }
  [data-theme="light"] {
    --bg:#f6f9ff; --surface:#ffffff; --card:#ffffff; --muted:#64748b; --text:#0f1724;
    --accent:#335dff; --accent-2:#0ea57e; --danger:#d14343; --glass: rgba(15,23,40,.03);
    --shadow:0 10px 30px rgba(15,23,40,.06);
  }

  * { box-sizing:border-box; margin:0; padding:0; }
  html,body { height:100%; scroll-behavior:smooth; }
  body {
    font-family:"Segoe UI", Inter, system-ui, Arial;
    background: var(--bg);
    color:var(--text);
    display:grid;
    grid-template-columns:260px 1fr;
    gap:20px;
    padding:20px;
    min-height:100vh;
    transition: all .3s ease-in-out;
  }

  /* Sidebar */
  .sidebar {
    position:sticky;
    top:20px;
    background:var(--surface);
    border-radius:var(--radius);
    padding:18px;
    border:1px solid var(--glass-strong);
    box-shadow:var(--shadow);
    display:flex;
    flex-direction:column;
    gap:12px;
    height:calc(100vh - 40px);
    transition:.3s;
  }
  .sidebar:hover { transform:translateY(-3px); }

  .brand { display:flex; gap:12px; align-items:center; padding-bottom:12px; border-bottom:1px solid var(--glass); }
  .logo {
    width:48px; height:48px;
    border-radius:12px; display:grid; place-items:center;
    font-weight:800; color:var(--accent-2);
    background:rgba(255,255,255,0.05);
    border:1px solid var(--glass);
    box-shadow:0 2px 6px rgba(0,0,0,.4);
  }
  .brand h1 { font-size:16px; font-weight:700; }
  .brand p { font-size:12px; color:var(--muted); }

  nav.nav { display:flex; flex-direction:column; gap:8px; margin-top:16px; }
  nav.nav a {
    display:flex; gap:12px; align-items:center;
    padding:12px; border-radius:10px;
    text-decoration:none; color:var(--text);
    font-weight:600; font-size:14px;
    border:1px solid transparent;
    transition:all .3s ease;
  }
  nav.nav a:hover {
    background:var(--glass);
    transform:translateX(6px);
  }
  nav.nav a.active {
    background:var(--glass-strong);
    border-color:var(--glass);
    box-shadow:inset 0 0 10px rgba(0,0,0,.2);
  }

  .foot { margin-top:auto; text-align:center; }
  .foot a {
    font-weight:bold;
    color:var(--danger);
    transition:.3s;
  }
  .foot a:hover { opacity:.8; }

  /* Hamburger button (mobile) */
  .hamburger {
    display:none;
    position:fixed;
    top:15px; left:15px;
    background:var(--accent);
    color:white;
    border:none;
    padding:10px 12px;
    border-radius:10px;
    font-size:18px;
    z-index:200;
    cursor:pointer;
    box-shadow:0 4px 10px rgba(0,0,0,.3);
    transition:.3s;
  }
  .hamburger:hover { transform:scale(1.05); }

  /* Main */
  main {
    padding:8px 0 24px;
    min-height:100vh;
    overflow:auto;
    animation: fadeIn 0.6s ease;
  }

  @keyframes fadeIn {
    from {opacity:0; transform:translateY(10px);}
    to {opacity:1; transform:translateY(0);}
  }

  .profile {
    display:flex; gap:16px; align-items:center;
    padding:18px; border-radius:16px;
    background:var(--card);
    border:1px solid var(--glass);
    margin-bottom:20px;
    box-shadow:0 4px 16px rgba(0,0,0,.35);
    transition:.3s;
  }
  .profile:hover { transform:scale(1.01); }
  .avatar img {
    width:100px; height:100px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid var(--accent);
    box-shadow:0 2px 12px rgba(0,0,0,0.5);
    transition:.3s;
  }
  .avatar img:hover { transform:scale(1.05); }
  .meta h2 { font-size:20px; font-weight:700; margin-bottom:4px; }
  .meta p { color:var(--muted); font-size:14px; }

  .dashboard-title {
    font-size:18px;
    font-weight:600;
    margin-bottom:12px;
    padding-bottom:6px;
    border-bottom:2px solid var(--accent);
    display:inline-block;
  }

  .cards {
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
    gap:16px;
    margin-bottom:20px;
  }
  .card {
    background:var(--card);
    border-radius:var(--radius);
    padding:16px;
    box-shadow:0 4px 14px rgba(0,0,0,.35);
    border:1px solid var(--glass);
    transition:.3s;
  }
  .card:hover { transform:translateY(-5px); }
  .card h4 { font-size:14px; color:var(--muted); margin-bottom:6px; }
  .card p { font-size:20px; font-weight:700; color:var(--accent); }

  .table-wrap {
    overflow:hidden;
    border-radius:16px;
    box-shadow:0 8px 24px rgba(0,0,0,.4);
    transition:.4s;
  }
  .table-wrap:hover { transform:scale(1.01); }
  .table-wrap img {
    width:100%;
    height:auto;
    display:block;
    transition:transform .4s ease;
  }
  .table-wrap img:hover { transform:scale(1.05); }

  footer {
    margin-top:18px;
    color:var(--muted);
    text-align:center;
    font-size:13px;
    padding-top:12px;
    border-top:1px solid var(--glass);
  }

  /* RESPONSIVE */
  @media (max-width:900px) {
    body { grid-template-columns:1fr; padding:10px; }
    .sidebar {
      position:fixed;
      top:0; left:0; bottom:0;
      transform:translateX(-100%);
      transition:transform .3s ease;
      width:240px;
    }
    .sidebar.open { transform:translateX(0); }
    .hamburger { display:block; }
    main { margin-top:60px; }
    .profile { flex-direction:column; text-align:center; }
  }

  @media (max-width:500px) {
    .meta h2 { font-size:16px; }
    .meta p { font-size:12px; }
    nav.nav a { font-size:13px; padding:10px; }
  }
</style>
</head>
<body data-theme="light">

<!-- Hamburger button -->
<button class="hamburger" onclick="toggleSidebar()">☰</button>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="brand">
    <div class="logo">BUK</div>
    <div>
      <h1>SMSS BUK</h1>
      <p class="small">Student Record</p>
    </div>
  </div>
  <nav class="nav">
    <a href="view.php" class="active">View Records</a>
    <a href="search.php">Search Student</a>
    <a href="addStudent.php">Add New Student</a>
  </nav>
  <div class="foot">
    <a href="logout.php">Logout</a>
  </div>
</aside>

<!-- MAIN -->
<main>
  <section class="profile">
    <div class="avatar">
      <img src="logo.png" alt="School Logo">
    </div>
    <div class="meta">
      <h2>Welcome, <?php echo $fullname; ?></h2>
      <p>Vice Principal Admin Office • Record Officer 1</p>
    </div>
  </section>

  <h3 class="dashboard-title">Staff Model Secondary School, Bayero University Kano</h3>

  <!-- Example dashboard stats -->
  <div class="cards">
    <div class="card">
      <h4>Total Students</h4>
      <p>1,250</p>
    </div>
    <div class="card">
      <h4>Male</h4>
      <p>720</p>
    </div>
    <div class="card">
      <h4>Female</h4>
      <p>530</p>
    </div>
    <div class="card">
      <h4>Graduated</h4>
      <p>110</p>
    </div>
  </div>

  <div class="table-wrap">
    <img src="bg1.png" alt="School Background">
  </div>

  <footer>&copy; 2025 SMSS BUK. All rights reserved.</footer>
</main>

<script>
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('open');
}
</script>
</body>
</html>

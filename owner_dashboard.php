<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MI AMORE Café — Owner Dashboard</title>
<style>
    /* ===== GENERAL STYLES ===== */
    body {
        margin: 0;
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #d8f3dc, #b7e4c7, #95d5b2);
        background-attachment: fixed;
        overflow: hidden;
        animation: fadeIn 1s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.98); }
        to { opacity: 1; transform: scale(1); }
    }

    /* ===== HEADER ===== */
    header {
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        text-align: center;
        padding: 20px 10px;
        color: #145a32;
        border-bottom: 3px solid #81c784;
        position: relative;
        animation: slideDown 0.8s ease-out;
    }

    header .logo {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 26px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    header img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        animation: floatLogo 3s ease-in-out infinite;
    }

    @keyframes floatLogo {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    @keyframes slideDown {
        from { transform: translateY(-50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* ===== NAVIGATION BAR ===== */
    nav {
        display: flex;
        justify-content: center;
        gap: 25px;
        background: rgba(240, 255, 240, 0.85);
        backdrop-filter: blur(10px);
        padding: 15px 10px;
        border-top: 1px solid #c8e6c9;
        border-bottom: 1px solid #c8e6c9;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
        animation: fadeUp 1s ease-in-out;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    nav a {
        text-decoration: none;
        color: #1b5e20;
        font-weight: 600;
        position: relative;
        padding: 8px 16px;
        border-radius: 25px;
        transition: all 0.3s ease;
    }

    nav a:hover {
        background: linear-gradient(135deg, #81c784, #66bb6a);
        color: white;
        box-shadow: 0 4px 10px rgba(102, 187, 106, 0.4);
        transform: translateY(-3px);
    }

    nav a.active {
        background: #388e3c;
        color: white;
        box-shadow: 0 4px 8px rgba(56, 142, 60, 0.3);
    }

    /* ===== MAIN CONTENT ===== */
    .main-container {
        position: relative;
        margin: 20px auto;
        width: 95%;
        height: calc(100vh - 190px);
        background: rgba(255, 255, 255, 0.85);
        border-radius: 25px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        animation: floatUp 1s ease;
    }

    @keyframes floatUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    iframe {
        width: 100%;
        height: 100%;
        border: none;
        border-radius: 25px;
    }

    /* ===== DECORATIVE GLOW CIRCLES ===== */
    .glow {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.6;
        z-index: -1;
        animation: pulseGlow 6s ease-in-out infinite alternate;
    }

    @keyframes pulseGlow {
        from { transform: scale(1); opacity: 0.5; }
        to { transform: scale(1.2); opacity: 0.8; }
    }

    .glow1 {
        width: 250px;
        height: 250px;
        background: #b7e4c7;
        top: 60px;
        left: 50px;
    }

    .glow2 {
        width: 300px;
        height: 300px;
        background: #95d5b2;
        bottom: 40px;
        right: 80px;
    }

    /* ===== FOOTER ===== */
    footer {
        text-align: center;
        background: rgba(255, 255, 255, 0.95);
        color: #145a32;
        padding: 12px;
        font-size: 14px;
        letter-spacing: 0.5px;
        border-top: 2px solid #a5d6a7;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
        position: relative;
        z-index: 10;
        animation: fadeUp 1.2s ease-in-out;
    }
</style>
</head>
<body>
    <!-- Animated Background Glow -->
    <div class="glow glow1"></div>
    <div class="glow glow2"></div>

    <!-- HEADER -->
    <header>
        <div class="logo">
            <img src="../uploads/cafe_logo.png" alt="Cafe Logo" onerror="this.style.display='none'">
            ☕ MI AMORE CAFÉ
        </div>
        <div style="font-size:14px; color:#388e3c; margin-top:5px;">Owner Dashboard</div>
    </header>

    <!-- NAVIGATION -->
    <nav>
        <a href="menu_management/menu_management.php" target="content_frame" class="active">Menu Management</a>
        <a href="#" onclick="alert('Staff Management coming soon!')">Staff Management</a>
        <a href="#" onclick="alert('Inventory coming soon!')">Inventory</a>
        <a href="#" onclick="alert('Sales Reports coming soon!')">Sales Reports</a>
        <a href="logout.php" style="color:#c62828;">Logout</a>
    </nav>

    <!-- MAIN CONTENT AREA -->
    <div class="main-container">
        <iframe name="content_frame" title="Dashboard Content"></iframe>
    </div>

    <!-- FOOTER -->
    <footer>© 2019–<?php echo date("Y"); ?> MI AMORE Café | All Rights Reserved</footer>
</body>
</html>

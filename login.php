<?php
session_start();
include 'db_connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Hardcoded owner credentials
    if ($username === "MIAMORE" && $password === "isthebest") {
        $_SESSION['role'] = 'owner';
        header("Location: owner_dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mi Amore | Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        height: 100vh;
        background: linear-gradient(180deg, #ffffff 40%, #b6d6c2 100%);
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        animation: fadeInBg 2s ease-in-out;
    }

    @keyframes fadeInBg {
        from {opacity: 0;}
        to {opacity: 1;}
    }

    .login-container {
        background: rgba(255, 255, 255, 0.9);
        padding: 40px;
        border-radius: 40px;
        width: 700px;
        height: 380px;
        display: flex;
        align-items: center;
        justify-content: space-around;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        position: relative;
        animation: slideUp 1.2s ease-in-out;
    }

    @keyframes slideUp {
        from {transform: translateY(40px); opacity: 0;}
        to {transform: translateY(0); opacity: 1;}
    }

    .left {
        text-align: center;
        width: 45%;
    }

    .logo {
        width: 160px;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    h2 {
        color: #356859;
        font-weight: 700;
        margin-top: 15px;
        letter-spacing: 1px;
    }

    .right {
        width: 45%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    input[type="text"], input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        margin: 10px 0;
        border: none;
        border-radius: 30px;
        outline: none;
        background-color: #9dd1b1;
        color: #1a3c34;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    input::placeholder {
        color: #285942;
    }

    input:focus {
        background-color: #aee1c7;
        box-shadow: 0 0 10px #76b29a;
        transform: scale(1.03);
    }

    button {
        width: 100%;
        background-color: #356859;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 30px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        margin-top: 10px;
        transition: all 0.3s ease;
    }

    button:hover {
        background-color: #285942;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(53, 104, 89, 0.3);
    }

    .error {
        color: #b33636;
        font-size: 0.9rem;
        margin-top: 12px;
        animation: shake 0.3s ease;
    }

    @keyframes shake {
        0%, 100% {transform: translateX(0);}
        25% {transform: translateX(-5px);}
        75% {transform: translateX(5px);}
    }

    footer {
        font-size: 12px;
        color: gray;
        position: absolute;
        bottom: 15px;
        width: 100%;
        text-align: center;
    }

    /* optional torn-paper decoration */
    .torn-paper {
        position: absolute;
        top: -30px;
        left: 0;
        width: 100%;
        height: 60px;
        background: url('paper-tear.png') center top / cover no-repeat;
        transform: rotate(180deg);
        opacity: 0.6;
    }
</style>
</head>
<body>

<div class="login-container">
    <div class="torn-paper"></div>

    <!-- LEFT SIDE: Logo and title -->
    <div class="left">
        <img src="logo.jpg" alt="Mi Amore Logo" class="logo">
        <h2>MI AMORE</h2>
        <p style="color:#285942; font-size:0.9rem; margin-top:5px;">Milk Tea • Coffee • Lemonade</p>
    </div>

    <!-- RIGHT SIDE: Login Form -->
    <div class="right">
        <form method="POST" autocomplete="off">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Log In</button>
            <?php if (!empty($error)): ?>
                <div class="error"><?= $error; ?></div>
            <?php endif; ?>
        </form>
    </div>

    <footer>© est 2019</footer>
</div>

<script>
    // Fade-in transition
    document.body.style.opacity = 0;
    window.addEventListener('load', () => {
        document.body.style.transition = 'opacity 1s';
        document.body.style.opacity = 1;
    });
</script>

</body>
</html>

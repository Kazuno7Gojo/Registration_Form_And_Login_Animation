<?php
session_start();

if (!isset($_SESSION['message'])) {
    header("Location: Login.html");
    exit();
}

$type = $_SESSION['message'];
$user = $_SESSION['user'] ?? "";

unset($_SESSION['message']);
?>

<!doctype html>
<html>
<head>

<!-- Google Font for Roman-style feel -->
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&display=swap" rel="stylesheet">

<style>

body {
    margin: 0;
    height: 100vh;
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

/* 🔺 BACKGROUND DESIGN */
body::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 50%;
    top: 0;
    background: #e684cd;
    clip-path: polygon(0 0, 100% 0, 50% 100%);
}

body::after {
    content: "";
    position: absolute;
    width: 100%;
    height: 50%;
    bottom: 0;
    background: rgba(220, 53, 69, 0.3); /* faint red */
    clip-path: polygon(0 100%, 100% 100%, 50% 0);
}

/* 🌟 CARD */
.card {
    position: relative;
    background: white;
    padding: 40px;
    border-radius: 20px;
    text-align: center;

    /* ✨ SHADOW */
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);

    z-index: 1;
    animation: fadeIn 1s ease;
}

/* ✔ CHECK */
.check {
    font-size: 60px;
    color: #28a745;
    animation: pop 0.5s ease;
}

/* 👑 ROMAN TEXT */
h1 {
    font-family: 'Cinzel', serif;
    font-size: 28px;
    margin-top: 10px;
}

/* BUTTON */
a {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 20px;
    background: #dc3545;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}

/* ANIMATIONS */
@keyframes pop {
    0% { transform: scale(0); }
    100% { transform: scale(1); }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

</style>
</head>

<body>

<div class="card">

<?php if ($type === "registered"): ?>

    <div class="check">✔</div>
    <h1>Registered Successfully</h1>
    <p>Your account has been created.</p>
    <a href="Login.html">Go to Login</a>

<?php elseif ($type === "login"): ?>

    <div class="check">✔</div>
    <h1>Welcome, <?php echo $user; ?> 👑</h1>
    <p>You have logged in successfully.</p>
    <a href="ReLiLo.php?logout=1">Logout</a>

    <!-- 🎉 Confetti -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
    confetti({
        particleCount: 150,
        spread: 70,
        origin: { y: 0.6 }
    });
    </script>

<?php endif; ?>

</div>

</body>
</html>
<?php
session_start();
$loginLink = "login.php";
$signUpLink = "signup.php";



?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="headerfooter.css">
    <title>Login</title>
    
</head>
<header>
    <div class="logo">
        <a href="index.php" style="text-decoration: none; color: inherit;">
            <img src="images/logo.png" alt="Dishcovery Logo" width="100" height="40">
        </a>
    </div>
    
    <div class="search-container">
    <form action="search.php" method="GET">
        <input type="text" placeholder="Search" class="search-box" name="search_query">
        <button type="submit" class="search-button">
            <i class="fas fa-search"></i> <!-- Font Awesome search icon -->
        </button>
    </form>
</div>

    
    <div class="profile">
        <?php if (isset($_SESSION['user_id'])) : ?>
            <a href="userdashboard.php" style="text-decoration: none;">
                <?php echo ucfirst(strtolower($_SESSION['user_name'])); ?>
            </a>
            <?php else : ?>
    <a href="signup.php" style="text-decoration:none">
        <i class="fas fa-user-plus"></i> 
    </a>
<?php endif; ?>


    </div>
</header>
<body>
<div class="unique-login-container">
    <form action="login_process.php" method="post">
        <h2>Login</h2>
        <?php if(isset($_GET['error'])) { ?>
            <p class="error-message"><?php echo $_GET['error']; ?></p>
        <?php } ?>

        <div class="input-group">
    <label class="input-label" for="uname">Username</label>
    <input class="input-text" type="text" id="uname" name="uname" placeholder="Enter your username" required />
</div>
<div class="input-group">
    <label class="input-label" for="password">Password</label>
    <input class="input-text" type="password" id="password" name="password" placeholder="Enter your password" required />
</div>

        <button class="submit-button" type="submit">Login</button>

        <div class="or-line">
            <span></span>
            <span class="or-text">or</span>
            <span></span>
        </div>

        <div class="signup-link">
            <p>Not a member yet? <a href="signup.php">Create new Account</a></p>
        </div>
    </form>
</div>
<div class="right">
    <h2>Quick Links</h2>
    <p><a href="#" style="text-decoration: none;">About us</a></p>
    <p><a href="#" style="text-decoration: none;">Terms & Conditions</a></p>
    <p><a href="#" style="text-decoration: none;">Privacy Policy</a></p>
    <p><a href="#" style="text-decoration: none;">Contact us</a></p>
</div>

<footer class="footer-bar">
    <p>&copy; <?php echo date("Y"); ?> Discovery</p>
</footer>
</body>
</html>

<?php
session_start();
$loginLink = "login.php";
$signUpLink = "signup.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="headerfooter.css">
    <link rel="stylesheet" href="signup.css">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Login Form</title>
</head>
<body style="font-family: Verdana; display: flex; flex-direction: column; min-height: 100vh;">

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
            <a href="login.php" style="text-decoration:none"><i class="fas fa-sign-in-alt"></i></a>
        <?php endif; ?>
    </div>
</header>

<div style="flex-grow: 1;"></div>

<div class="container">
    <form action="signup_process.php" method="post" onsubmit="return validateForm()">
        <h2 class="center-heading">Sign Up</h2>

        <?php if (isset($_GET['error'])) { ?>
            <p class="error"><?php echo $_GET['error']; ?></p>
        <?php } ?>

        <div class="input-group">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required class="login-input"/>
            <p id="fullname-error" class="error"></p>
        </div>

        <div class="input-group">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" placeholder="Enter your email" required class="login-input"
                   oninput="validateEmail(this.value)">
            <p id="email-error" class="error"></p>
        </div>

        <div class="input-group">
            <label for="uname">Username</label>
            <input type="text" id="uname" name="uname" placeholder="Choose a username" required class="login-input"/>
            <p id="uname-error" class="error"></p>
        </div>

        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Choose a password" required
                   class="login-input" minlength="8"/>
        </div>

        <button type="submit" class="btn">Sign Up</button>

        <div class="or-line">
            <span></span>
            <span class="or">or</span>
            <span></span>
        </div>

        <div class="signup-link">
            <p>Already a member? <a href="login.php">Log in</a></p>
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

<!-- Client-side validation script -->
<script>
    function validateEmail(email) {
        var emailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
        var errorElement = document.getElementById('email-error');

        if (emailPattern.test(email)) {
            errorElement.textContent = '';
        } else {
            errorElement.textContent = 'Enter a valid Gmail address';
        }
    }

    function validateForm() {
        var fullname = document.getElementById('fullname').value;
        var fullnamePattern = /^[a-zA-Z\s]+$/; // Allow letters and spaces
        var fullnameErrorElement = document.getElementById('fullname-error');

        var uname = document.getElementById('uname').value;
        var unamePattern = /^[a-zA-Z]{5,8}[0-9]{3}?$/;
        var unameErrorElement = document.getElementById('uname-error');

        if (!fullnamePattern.test(fullname)) {
            fullnameErrorElement.textContent = 'Invalid Full Name. Please use only letters and spaces.';
            return false;
        } else {
            fullnameErrorElement.textContent = '';
        }

        if (!unamePattern.test(uname)) {
            unameErrorElement.textContent = 'Invalid Username. It must have 5 to 8 letters and may have 3 numbers at the end.';
            return false;
        } else {
            unameErrorElement.textContent = '';
        }

        // Add additional validation rules if needed...

        return true;
    }
</script>


</body>
</html>

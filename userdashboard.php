<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "disco";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_name = $_SESSION['user_name'];

// Fetch user's profile information
$sql_profile = "SELECT fullname, email, profile_picture FROM users WHERE username = '$user_name'";
$result_profile = $conn->query($sql_profile);

if ($result_profile->num_rows > 0) {
    $row_profile = $result_profile->fetch_assoc();
    $userProfile = array(
        'name' => $row_profile['fullname'],
        'email' => $row_profile['email'],
        'avatar' => $row_profile['profile_picture']
    );
} else {
    echo "No user found.";
}

// Fetch user's posts
$sql_posts = "SELECT id, description, image, created_at, food_name FROM posts WHERE uploaded_by = '$user_name' ORDER BY created_at DESC";
$result_posts = $conn->query($sql_posts);

$conn->close();
?>


<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="search.css">
    <link rel="stylesheet" href="headerfooter.css">
    <link rel="stylesheet" href="userdashboard.css">
</head>
<body style="font-family: Verdana; ">
<header>
    <div class="logo">
        <a href="index.php" style="text-decoration: none; color: inherit;">
            <img src="images/logo.png" alt="Dishcovery Logo" width="100" height="40">
        </a>
    </div>
    
     <div class="profile">
        <a href="logout.php" style="text-decoration: none;">Log Out</a>
    </div>
</header>

<main class="container">
    <section class="content">
        <div class="user-profile-box">
            <div class="profile-header">
                <h2>Your Profile</h2>
                
        
            </div>
            <div class="profile-picture">
                <img src="<?php echo $userProfile['avatar']; ?>" alt="Profile Picture">
            </div>
            <div class="profile-details">
                <p><strong>Name:</strong> <?php echo $userProfile['name']; ?></p>
                <p><strong>Email:</strong> <?php echo $userProfile['email']; ?></p>
            </div>
            <!-- Edit Profile button -->
            <div class="edit-profile-button">
                    <a href="edit-profile.php" class="edit-button">Edit Profile</a>
                    <br><br>
                    <div class="search-container">
    <a href="post-upload.php" style="text-decoration: none;">Upload a Recipe</a>
    </div>
                </div>
        </div>
    </section>
</main>

<section class="edit-posts-section">
    <h2>Your Posts</h2>
    <div class="post-container"> 
        <?php
        if ($result_posts->num_rows > 0) {
            while ($row_posts = $result_posts->fetch_assoc()) {
                $postId = $row_posts['id'];
                $postDescription = $row_posts['description'];
                $postImage = $row_posts['image'];
                $postCreatedAt = $row_posts['created_at'];
                $foodName = $row_posts['food_name']; // New variable for food name
        ?>
        <div class="post">
            <img src="postspic/<?php echo $postImage; ?>" alt="Post Image">
            <p><strong>Food Name:</strong> <?php echo $foodName; ?></p> <!-- Display food name -->
            <p><strong>Description:</strong> <?php echo $postDescription; ?></p>
            <p><strong>Posted on:</strong> <?php echo $postCreatedAt; ?></p>
            <div class="post-actions">
                <a href="edit-post.php?id=<?php echo $postId; ?>" class="edit-button">Edit</a>
                <a href="delete-post.php?id=<?php echo $postId; ?>" class="delete-button">Delete</a>
            </div>
        </div>
        <?php
            }
        } else {
        ?>
        <p>No posts available.</p>
        <?php
        }
        ?>
    </div>
</section>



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

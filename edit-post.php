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

if (isset($_GET['id'])) {
    $post_id = $_GET['id'];

    // Fetch the post for editing
    $sql_post = "SELECT id, description, image, food_name FROM posts WHERE id = ? AND uploaded_by = ?";
    $stmt = $conn->prepare($sql_post);
    $stmt->bind_param("ss", $post_id, $user_name);
    $stmt->execute();
    $result_post = $stmt->get_result();

    if ($result_post->num_rows == 1) {
        $row_post = $result_post->fetch_assoc();
        $postDescription = $row_post['description'];
        $postImage = $row_post['image'];
        $foodName = $row_post['food_name'];
    } else {
        echo "Post not found.";
        exit();
    }
} else {
    echo "Post ID not provided.";
    exit();
}

$updateSuccessMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form submission for editing the post
    $newDescription = $_POST['description'];
    $newFoodName = $_POST['food_name'];

    if ($_FILES['new_image']['error'] === UPLOAD_ERR_OK) {
        $newImageName = $_FILES['new_image']['name'];
        $newImageTmpPath = $_FILES['new_image']['tmp_name'];
        
        // Move the uploaded image to a suitable location
        $newImagePath = "postspic/" . $newImageName;
        move_uploaded_file($newImageTmpPath, $newImagePath);

        // Update the image path in the database
        $sql_update_image = "UPDATE posts SET image = ? WHERE id = ?";
        $stmt_update_image = $conn->prepare($sql_update_image);
        $stmt_update_image->bind_param("ss", $newImageName, $post_id);
        if ($stmt_update_image->execute()) {
            // Success
        } else {
            echo "Error updating image: " . $conn->error;
        }
    }

    // Update description and food name
    $sql_update = "UPDATE posts SET description = ?, food_name = ? WHERE id = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("sss", $newDescription, $newFoodName, $post_id);
    if ($stmt_update->execute()) {
        $updateSuccessMessage = "Post updated successfully.";
        
        // Redirect to userdashboard.php after successful update
        header("Location: userdashboard.php");
        exit();
    } else {
        echo "Error updating post: " . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="search.css">
    <link rel="stylesheet" href="headerfooter.css">
    <link rel="stylesheet" href="editpost.css">
</head>
<body style="font-family: Verdana; ">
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

<main class="container">
    <section class="edit-post-section">
        <h2>Edit Post</h2>
        <?php if (!empty($updateSuccessMessage)) : ?>
            <p style="color: green;"><?php echo $updateSuccessMessage; ?></p>
        <?php endif; ?>
        <div class="edit-post-form">
            <form method="POST" enctype="multipart/form-data">
                <label for="new_image">New Image:</label>
                <input type="file" name="new_image" accept="image/*">

                <label for="description">Description:</label>
                <textarea name="description" id="description" rows="4" required><?php echo $postDescription; ?></textarea>

                <label for="food_name">Food Name:</label>
                <input type="text" name="food_name" id="food_name" value="<?php echo $foodName; ?>" required>

                <input type="submit" value="Save Changes" class="edit-button">
            </form>
        </div>
    </section>
</main>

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

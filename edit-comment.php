<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "disco";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_SESSION['user_id']) && isset($_GET['comment_id'])) {
    $user_id = $_SESSION['user_id'];
    $comment_id = $_GET['comment_id'];

    // Fetch the comment to be edited, including user_id
    $sql_comment = "SELECT * FROM comments WHERE id = '$comment_id' AND user_id = '$user_id'";
    $result_comment = $conn->query($sql_comment);

    if ($result_comment->num_rows == 1) {
        $row_comment = $result_comment->fetch_assoc();
        $comment_text = $row_comment['comment_text'];
        $post_id = $row_comment['post_id'];
        $comment_user_id = $row_comment['user_id']; // Retrieve user_id
    } else {
        echo "Comment not found or you are not the owner of this comment.";
        exit(); // Exit the script
    }
} else {
    echo "Invalid request.";
    exit(); // Exit the script
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_comment_text = $_POST['new_comment_text'];
    
    // Validate and sanitize the input
    $new_comment_text = htmlspecialchars($new_comment_text);
    
    $sql_update_comment = "UPDATE comments SET comment_text = '$new_comment_text'
                           WHERE id = '$comment_id' AND user_id = '$user_id'";
    
    if ($conn->query($sql_update_comment) === TRUE) {
        header("Location: viewpost.php?post_id=" . $post_id);
        exit(); // Exit the script
    } else {
        echo "Error updating comment: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="search.css">
    <link rel="stylesheet" href="headerfooter.css">
    <link rel="stylesheet" href="edit-comment.css">
</head>
<body style="font-family: Verdana; ">
<header>
    <div class="logo">
        <a href="index.php" style="text-decoration: none; color: inherit;">
            <img src="images/logo.png" alt="Dishcovery Logo" width="50" height="40">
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


<div class="main">
    <div class="edit-comment-form">
        <h2>Edit Comment</h2>
        <form action="" method="post">
            <textarea name="new_comment_text" rows="15" cols="50"><?php echo $comment_text; ?></textarea>
            <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
            <input type="submit" value="Save Changes">
        </form>
    </div>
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

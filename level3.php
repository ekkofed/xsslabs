<?php
session_start();

// Simulating a "database" with a session variable
if (!isset($_SESSION['comments'])) {
    $_SESSION['comments'] = [];
}

// VULNERABILITY: Stored XSS in comment body.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    // The comment is stored directly without sanitization.
    $_SESSION['comments'][] = ['text' => $_POST['comment'], 'author' => 'Guest'];
    header('Location: level3.php'); // Redirect to prevent form resubmission
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Level 3: Stored XSS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; Back to Levels</a>
        <h1>Level 3: Stored XSS</h1>
        <p>Leave a comment on our guestbook. Your comment will be saved and displayed to all visitors.</p>

        <form method="POST" action="">
            <textarea name="comment" placeholder="Leave your comment here..."></textarea>
            <input type="submit" value="Submit Comment">
        </form>

        <hr>
        <h3>Guestbook Entries:</h3>
        <?php
        foreach ($_SESSION['comments'] as $comment) {
            // VULNERABILITY: Directly echoing stored data without encoding.
            echo "<div class='comment'>";
            echo "<strong>" . htmlspecialchars($comment['author']) . " says:</strong>";
            echo "<p>" . $comment['text'] . "</p>"; // The vulnerable part
            echo "</div>";
        }
        ?>

        <div class="hintbox">
            <h4>Hint:</h4>
            <p>Try submitting a comment containing a <code>&lt;script&gt;</code> tag. Then refresh the page.</p>
        </div>
    </div>
</body>
</html>

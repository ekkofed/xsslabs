<?php
// This is a standalone page, but for simplicity, we'll imagine it's included by index.php
// In a real app, you'd have a proper header/footer system.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Level 1: Basic Reflected XSS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; Back to Levels</a>
        <h1>Level 1: Basic Reflected XSS</h1>
        <p>This page reflects your input directly back at you. Try searching for something.</p>
        
        <form method="GET" action="">
            <input type="text" name="search" placeholder="Enter your search term...">
            <input type="submit" value="Search">
        </form>

        <?php
        if (isset($_GET['search'])) {
            // VULNERABILITY: Directly echoing user input without any encoding.
            echo "<h3>Search Results for: " . $_GET['search'] . "</h3>";
        }
        ?>

        <div class="hintbox">
            <h4>Hint:</h4>
            <p>What happens if you search for HTML tags like <code>&lt;h1&gt;hello&lt;/h1&gt;</code>?</p>
        </div>
    </div>
</body>
</html>

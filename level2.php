<?php
// VULNERABILITY: A weak, case-sensitive blacklist filter.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Level 2: Bypassing a Simple Filter</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; Back to Levels</a>
        <h1>Level 2: Bypassing a Simple Filter</h1>
        <p>The developer of this site has tried to block XSS by removing the word "script". Can you bypass it?</p>

        <form method="GET" action="">
            <input type="text" name="search" placeholder="Enter your search term...">
            <input type="submit" value="Search">
        </form>

        <?php
        if (isset($_GET['search'])) {
            $input = $_GET['search'];
            // The flawed filter
            $input = str_replace("script", "", $input);
            echo "<h3>Search Results for: " . $input . "</h3>";
        }
        ?>

        <div class="hintbox">
            <h4>Hint:</h4>
            <p>The filter is case-sensitive. Are there other HTML tags that can execute JavaScript, like <code>&lt;img&gt;</code> or <code>&lt;svg&gt;</code>?</p>
        </div>
    </div>
</body>
</html>

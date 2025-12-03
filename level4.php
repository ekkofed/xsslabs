<?php
// VULNERABILITY: Reflected XSS inside an HTML attribute.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Level 4: XSS in an HTML Attribute</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; Back to Levels</a>
        <h1>Level 4: XSS in an HTML Attribute</h1>
        <p>Customize your profile settings. Your input is placed inside an HTML attribute.</p>

        <form method="GET" action="">
            <label for="country">Enter your country:</label>
            <input type="text" id="country" name="country" placeholder="e.g., USA">
            <input type="submit" value="Update">
        </form>

        <?php
        if (isset($_GET['country'])) {
            $country = $_GET['country'];
            // VULNERABILITY: Input is placed inside the 'value' attribute without proper encoding.
            echo "<h3>Your profile has been updated!</h3>";
            echo "<p>Your Country: <input type='text' value='" . $country . "' readonly></p>";
        }
        ?>

        <div class="hintbox">
            <h4>Hint:</h4>
            <p>View the page source. Your input is inside `value="..."`. You need to close the double quote and the input tag first. Think about event handlers like <code>onmouseover</code>.</p>
        </div>
    </div>
</body>
</html>

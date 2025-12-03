<?php
// No server-side vulnerability here. The page source is "clean".
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Level 5: DOM-based XSS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; Back to Levels</a>
        <h1>Level 5: DOM-based XSS</h1>
        <p>This page uses JavaScript to display a welcome message based on the URL.</p>
        <p>Try changing the part of the URL after the <code>#</code> symbol.</p>
        
        <div id="welcomeMessage"></div>

        <div class="hintbox">
            <h4>Hint:</h4>
            <p>The vulnerability is not in the PHP code. Use your browser's developer tools to inspect the JavaScript. Look at how it uses <code>innerHTML</code>. The URL fragment is accessible via <code>window.location.hash</code>.</p>
        </div>
    </div>

    <script>
        // VULNERABILITY: Using innerHTML to render unsanitized data from the URL fragment.
        const hash = window.location.hash.substring(1); // Get the part after '#'
        if (hash) {
            document.getElementById('welcomeMessage').innerHTML = "Welcome, " + hash;
        } else {
            document.getElementById('welcomeMessage').innerHTML = "Welcome, Guest!";
        }
    </script>
</body>
</html>

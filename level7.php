<?php
// VULNERABILITY: Input is reflected inside a JS template literal without proper sanitization.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Level 7: XSS in a JavaScript Context</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; Back to Levels</a>
        <h1>Level 7: XSS in a JavaScript Context</h1>
        <p>This page dynamically generates a welcome message using JavaScript. Your input is placed inside a JS template literal.</p>

        <form method="GET" action="">
            <label for="username">Enter your username:</label>
            <input type="text" id="username" name="username" placeholder="e.g., alice">
            <input type="submit" value="Set Username">
        </form>

        <div id="welcome-container"></div>

        <script>
            // VULNERABILITY: The username is directly embedded into a template literal.
            // An attacker needs to break out of the backticks (``) to execute arbitrary JS.
            const username = "<?= isset($_GET['username']) ? $_GET['username'] : 'Guest' ?>";
            const welcomeContainer = document.getElementById('welcome-container');
            
            // Using a template literal to render the HTML
            welcomeContainer.innerHTML = `<h1>Welcome, ${username}!</h1>`;
        </script>

        <div class="hintbox">
            <h4>Hint:</h4>
            <p>View the page source. Your input is inside `const username = \`...\`;`. You need to close the backtick, add your JavaScript, and then re-open a backtick to avoid syntax errors. For example: <code>\`; alert(1); \`</code></p>
        </div>
    </div>
</body>
</html>

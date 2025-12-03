<?php
// This page simulates a modern app with a CSP and a better filter.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Level 6: CSP Bypass</title>
    <link rel="stylesheet" href="style.css">
    <!-- 
      VULNERABILITY: The CSP is strict but allows scripts from the same origin.
      The 'level6.php' endpoint itself can be abused to return JavaScript.
      The filter blocks common tags and event handlers.
    -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self'; object-src 'none';">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; Back to Levels</a>
        <h1>Level 6: CSP Bypass</h1>
        <p>This application has a strong CSP and a smart filter. The developer thinks it's secure.</p>
        <p>The page accepts a 'callback' parameter to return data in a JSONP-like format. Can you abuse this?</p>

        <form method="GET" action="">
            <label for="callback">Enter a callback function name:</label>
            <input type="text" id="callback" name="callback" placeholder="e.g., myFunction">
            <input type="submit" value="Get Data">
        </form>

        <?php
        if (isset($_GET['callback'])) {
            $input = $_GET['callback'];
            
            // A more advanced, regex-based filter.
            // It blocks tags, event handlers, and common JS keywords/schemes.
            $pattern = '/<.*?[\s\'"]on.*?=.*?>|javascript:|vbscript:|data:text\/html/i';
            $input = preg_replace($pattern, "", $input);

            // Check if the input looks like a function name (alphanumeric, underscore)
            if (preg_match('/^[a-zA-Z0-9_]+$/', $input)) {
                // VULNERABILITY: The application echoes the "callback" name directly.
                // An attacker can set the callback to a valid JS payload.
                header('Content-Type: application/javascript');
                echo "/* API Response */\n";
                echo $input . "({ 'user': 'test', 'data': 'some_data' });";
            } else {
                echo "<p style='color:red;'>Invalid characters in callback name.</p>";
            }
        }
        ?>

        <div class="hintbox">
            <h4>Hint:</h4>
            <p>The CSP blocks inline scripts (`<script>...</script>`) but allows scripts loaded from the same origin. Look at how the `callback` parameter is used. Can you make the server itself serve your malicious script?</p>
        </div>
    </div>
</body>
</html>

<?php
// This level has no server-side vulnerability. It's purely a client-side (DOM) issue.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Level 8: DOM Clobbering</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; Back to Levels</a>
        <h1>Level 8: DOM Clobbering</h1>
        <p>This page loads a configuration object from a script. However, some user input is rendered to the page before the script runs.</p>
        <p>Can you manipulate the DOM to change the script's behavior and achieve XSS?</p>

        <?php
        if (isset($_GET['ad'])) {
            // This input is placed on the page before the main script runs.
            // An attacker can use this to inject HTML elements with an 'id' or 'name'.
            // Note: htmlspecialchars is used here, so you can't inject tags directly.
            // The clobbering must happen via the URL hash (#).
            echo "<div id='ad-container'>" . htmlspecialchars($_GET['ad']) . "</div>";
        }
        ?>

        <div id="config-display"></div>

        <script>
            // The script expects a global 'config' object.
            // It will use 'config.apiEndpoint' to load and execute a script.
            // VULNERABILITY: If 'config' is not defined, the browser might reference
            // a DOM element with the ID 'config' instead.
            const configDisplay = document.getElementById('config-display');
            let apiEndpoint;

            if (typeof config !== 'undefined' && config.apiEndpoint) {
                apiEndpoint = config.apiEndpoint;
            } else {
                // Fallback if config is missing
                apiEndpoint = 'safe-endpoint.js';
            }

            configDisplay.innerHTML = `Loading script from: ${apiEndpoint}`;

            // This is where the execution happens. If we control apiEndpoint, we win.
            const script = document.createElement('script');
            script.src = apiEndpoint;
            document.head.appendChild(script);
        </script>

        <div class="hintbox">
            <h4>Hint:</h4>
            <p>The goal is to control the `apiEndpoint` variable. The script checks for a global `config` object. You can't create this object directly, but you can influence the DOM. Use the URL fragment (e.g., `#<img id=config name=apiEndpoint src=...>`) to create an element that the script might mistake for the `config` object. An `<img>` tag with a `name` attribute can be used to set properties.</p>
        </div>
    </div>
</body>
</html>

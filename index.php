<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XSS Labs - A Pentester's Playground</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome to XSS Labs</h1>
        <p>This is a deliberately vulnerable web application designed for experienced pentesters to practice and sharpen their Cross-Site Scripting (XSS) testing skills.</p>
        <p><strong>Your goal for each level is to execute a JavaScript <code>alert(1)</code> box.</strong></p>
        <p>Navigate through the levels to face increasingly complex challenges.</p>

        <div class="levels">
            <h2>Levels</h2>
            <a href="?page=level1" class="level-link">Level 1: Basic Reflected XSS</a>
            <a href="?page=level2" class="level-link">Level 2: Bypassing a Simple Filter</a>
            <a href="?page=level3" class="level-link">Level 3: Stored XSS</a>
            <a href="?page=level4" class="level-link">Level 4: XSS in an HTML Attribute</a>
	        <a href="?page=level5" class="level-link">Level 5: DOM-based XSS</a>
            <hr>
            <a href="?page=level6" class="level-link">Level 6: Advanced Filter & CSP Bypass</a>
            <a href="?page=level7" class="level-link">Level 7: XSS in a JavaScript Context</a>
            <a href="?page=level8" class="level-link">Level 8: DOM Clobbering</a>
            <a href="?page=level9" class="level-link">Level 9: Chaining Self-XSS and CSRF</a>
        </div>
    </div>
</body>
</html>

<?php
// Simple router to include the correct level page
if (isset($_GET['page'])) {
    $page = $_GET['page'];
    // Sanitize page name to prevent LFI (though this whole app is vuln)
    $page = str_replace(array('/', '\\', '.'), '', $page);
    if (file_exists($page . '.php')) {
        include($page . '.php');
        exit(); // Stop rendering the main page after including the level
    }
}
?>

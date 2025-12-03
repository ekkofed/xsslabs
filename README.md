# XSS Labs: A Pentester's Playground

[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D7.0-777BB4.svg)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

> ⚠️ **FOR EDUCATIONAL PURPOSES ONLY** ⚠️
>
> This application is **intentionally vulnerable** and is designed to be a safe, controlled environment for learning about Cross-Site Scripting (XSS) vulnerabilities.
>
> **DO NOT** deploy this code on a public-facing server or any production environment. Unauthorized access to systems containing this code can lead to severe security breaches.

## 📖 Description

XSS Labs is a deliberately insecure web application designed for penetration testers, security researchers, and developers to practice and sharpen their XSS testing skills. The application is structured in progressive levels, starting from the most basic reflected XSS and moving to more complex, real-world scenarios involving filters, Content Security Policies (CSP), and advanced client-side vulnerabilities.

The goal for each level is simple: **execute a JavaScript `alert(1)` box.**

## 🎯 Levels Overview

The lab is divided into two main sections: Core Levels and Advanced Levels.

| Level | Name | Type | Difficulty |
| :--- | :--- | :--- | :--- |
| 1 | Basic Reflected XSS | Reflected | ⭐ |
| 2 | Bypassing a Simple Filter | Reflected | ⭐⭐ |
| 3 | Stored XSS | Stored | ⭐⭐ |
| 4 | XSS in an HTML Attribute | Reflected | ⭐⭐⭐ |
| 5 | DOM-based XSS | DOM | ⭐⭐⭐ |
| 6 | Advanced Filter & CSP Bypass | Reflected | ⭐⭐⭐⭐ |
| 7 | XSS in a JavaScript Context | Reflected | ⭐⭐⭐⭐ |
| 8 | DOM Clobbering | DOM | ⭐⭐⭐⭐⭐ |
| 9 | Chaining Self-XSS and CSRF | Stored / CSRF | ⭐⭐⭐⭐⭐ |

## 🚀 Setup and Installation

To run this lab, you need a local web server with PHP support. The easiest way to achieve this is by using a local development stack.

### Prerequisites

*   A local server environment like **XAMPP**, **WAMP**, **MAMP**, or **Docker**.

### Steps

1.  **Clone or Download** this repository to your local machine.
2.  **Move the Files:** Place the entire `xss-labs` directory into your local server's web root (e.g., `htdocs/` for XAMPP, `www/` for WAMP).
3.  **Start Your Server:** Launch Apache and MySQL from your XAMPP/WAMP/MAMP control panel.
4.  **File Permissions:** Ensure your web server has permission to write to the `comments.json` file for Level 9 to function correctly.
5.  **Access the Application:** Open your web browser and navigate to `http://localhost/xss-labs/`.

## 📁 Project Structure

```
xss-labs/
├── index.php           # Main page and router
├── level1.php          # Basic Reflected XSS
├── level2.php          # Reflected XSS with a simple filter
├── level3.php          # Stored XSS (uses session)
├── level4.php          # Reflected XSS in an HTML attribute
├── level5.php          # DOM-based XSS
├── level6.php          # Advanced Filter & CSP Bypass
├── level7.php          # XSS in a JavaScript Context
├── level8.php          # DOM Clobbering
├── level9.php          # Chaining Self-XSS and CSRF
├── comments.json       # "Database" for Level 9 (create this file)
├── style.css           # Stylesheet for the application
└── README.md           # This file
```

<details>
<summary><strong>🔓 Solutions and Vulnerability Details (Spoilers!)</strong></summary>

### Level 1: Basic Reflected XSS
*   **Vulnerability:** The `search` parameter is directly echoed into the HTML without any sanitization.
*   **Payload:** `<script>alert(1)</script>`

### Level 2: Bypassing a Simple Filter
*   **Vulnerability:** A weak blacklist filter removes the string "script" (case-sensitive).
*   **Payload:** `<ScRiPt>alert(1)</ScRiPt>` or `<img src=x onerror=alert(1)>`

### Level 3: Stored XSS
*   **Vulnerability:** User-submitted comments are stored in the session and displayed to the page without sanitization.
*   **Payload:** Submit a comment with `<script>alert(1)</script>`. The alert will trigger on every page load for that session.

### Level 4: XSS in an HTML Attribute
*   **Vulnerability:** Input is reflected inside the `value` attribute of an `<input>` tag.
*   **Payload:** `"><script>alert(1)</script>` or `' onmouseover="alert(1) `

### Level 5: DOM-based XSS
*   **Vulnerability:** Client-side JavaScript uses `innerHTML` to render unsanitized data from the URL fragment (`#`).
*   **Payload:** Navigate to `.../level5.php#<script>alert(1)</script>`

### Level 6: Advanced Filter & CSP Bypass
*   **Vulnerability:** A CSP allows scripts from the same origin. The `callback` parameter is echoed in a JavaScript response, allowing the attacker to make the server itself serve the malicious script.
*   **Payload:** `?callback=alert(1);/*`

### Level 7: XSS in a JavaScript Context
*   **Vulnerability:** Input is reflected inside a JavaScript template literal (backticks ``).
*   **Payload:** `` `${alert(1)}` `` or `'; alert(1);//`

### Level 8: DOM Clobbering
*   **Vulnerability:** The script checks for a global `config` object. An attacker can clobber this by creating a DOM element with `id="config"` and `name="apiEndpoint"`.
*   **Payload:** Navigate to `.../level8.php#<img id=config name=apiEndpoint src=x onerror=alert(1)>`

### Level 9: Chaining Self-XSS and CSRF
*   **Vulnerability:** A Self-XSS on the profile page is chained with a CSRF vulnerability on the comment submission form.
*   **Payload:**
    1.  Create a CSRF exploit page hosted elsewhere.
    2.  This page contains a form that auto-submits a POST request to `level9.php` with the XSS payload in the `comment` field.
    3.  Trick an admin into visiting the CSRF exploit page. The comment containing the XSS payload will be posted to the guestbook.

</details>

## 🕵️ Beyond the Lab: The Blackhat Perspective

Finding an XSS vulnerability is just the beginning. A real-world attacker's next steps are far more malicious:

*   **Session Hijacking:** Stealing session cookies to impersonate a user.
*   **Credential Harvesting:** Injecting fake login forms to steal passwords.
*   **Keylogging:** Recording every keystroke the victim makes.
*   **Browser Exploitation:** Hooking the browser with a framework like **BeEF** to take full control.
*   **Chaining for RCE:** Using XSS to target an admin and gain Remote Code Execution on the server.

This lab helps you build the foundational skills needed to understand and defend against these advanced threats.

## 🤝 Contributing

Contributions are welcome! If you have an idea for a new level or an improvement, please:
1.  Fork the repository.
2.  Create a new branch (`git checkout -b feature/AmazingLevel`).
3.  Commit your changes (`git commit -m 'Add some AmazingLevel'`).
4.  Push to the branch (`git push origin feature/AmazingLevel`).
5.  Open a Pull Request.

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## ⚖️ Disclaimer

This software is provided for educational and research purposes only. The authors are not responsible for any misuse of this application. Users are expected to adhere to all applicable laws and regulations and to only use this tool in environments where they have explicit permission to test.

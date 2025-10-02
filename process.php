<?php
// process.php

// Check request method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $name  = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));

    // Validate
    if (empty($name) || empty($email)) {
        echo "❌ Both fields are required!";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "❌ Invalid email format!";
        exit;
    }

    // Save to a file in this directory
    $data = "Name: $name | Email: $email\n";
    file_put_contents("submissions.txt", $data, FILE_APPEND);

    echo "✅ Thanks $name, your submission has been saved.";
} else {
    echo "❌ Invalid request.";
}
?>

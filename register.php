<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $gender = $_POST['gender'];
    $hobbies = isset($_POST['hobbies']) ? implode(", ", $_POST['hobbies']) : "";
    $country = $_POST['country'];

    // Re-validation
    if (empty($fullname) || empty($email) || empty($username) || empty($password) || empty($confirm_password) || empty($gender) || empty($country)) {
        die("All fields are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    if ($password !== $confirm_password) {
        die("Passwords do not match.");
    }

    // Check for duplicate username
    $file = 'users.txt';
    $users = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES) : [];
    foreach ($users as $user) {
        $data = explode("|", $user);
        if ($data[2] === $username) {
            die("Username already exists.");
        }
    }

    // Store user info
    $userData = $fullname . "|" . $email . "|" . $username . "|" . password_hash($password, PASSWORD_DEFAULT) . "|" . $gender . "|" . $hobbies . "|" . $country . "\n";
    file_put_contents($file, $userData, FILE_APPEND);

    echo "Registration successful! <a href='login.html'>Login here</a>";
}
?>

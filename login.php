<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        die("All fields are required.");
    }

    $file = 'users.txt';
    if (!file_exists($file)) {
        die("No registered users yet.");
    }

    $users = file($file, FILE_IGNORE_NEW_LINES);
    foreach ($users as $user) {
        $data = explode("|", $user);

        // $data[0]=fullname, $data[1]=email, $data[2]=username, $data[3]=password, $data[4]=gender, $data[5]=hobbies, $data[6]=country
        if ($data[2] === $username && password_verify($password, $data[3])) {
            echo "
            <html>
            <head>
                <title>User Dashboard</title>
                <link rel='stylesheet' href='style.css'>
                <style>
                    body {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        height: 100vh;
                        background: #f4f4f9;
                        font-family: Arial, sans-serif;
                    }
                    .card {
                        background: #fff;
                        padding: 20px 30px;
                        border-radius: 12px;
                        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
                        width: 400px;
                        text-align: center;
                    }
                    h2 {
                        margin-bottom: 20px;
                        color: #333;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-top: 15px;
                    }
                    td {
                        padding: 8px;
                        border-bottom: 1px solid #ddd;
                        text-align: left;
                    }
                    td:first-child {
                        font-weight: bold;
                        color: #555;
                    }
                    .logout-btn {
                        margin-top: 20px;
                        padding: 10px 15px;
                        background: #e74c3c;
                        color: white;
                        border: none;
                        border-radius: 6px;
                        cursor: pointer;
                        font-size: 14px;
                        transition: 0.3s;
                    }
                    .logout-btn:hover {
                        background: #c0392b;
                    }
                </style>
            </head>
            <body>
                <div class='card'>
                    <h2>Welcome, {$data[2]}!</h2>
                    <table>
                        <tr><td>Full Name</td><td>{$data[0]}</td></tr>
                        <tr><td>Email</td><td>{$data[1]}</td></tr>
                        <tr><td>Gender</td><td>{$data[4]}</td></tr>
                        <tr><td>Hobbies</td><td>{$data[5]}</td></tr>
                        <tr><td>Country</td><td>{$data[6]}</td></tr>
                    </table>
                    <form action='login.html' method='get'>
                        <button type='submit' class='logout-btn'>Logout</button>
                    </form>
                </div>
            </body>
            </html>";
            exit;
        }
    }

    die("Invalid username or password.");
}
?>

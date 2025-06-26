<?php
// PHP Code to handle form submission
$successMsg = $errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data safely
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Simple validation
    if (empty($name) || empty($email) || empty($password)) {
        $errorMsg = "All fields are required.";
    } else {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Database connection
        $conn = new mysqli("localhost", "your_username", "your_password", "your_database_name");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sss", $name, $email, $hashedPassword);
            if ($stmt->execute()) {
                $successMsg = "Registration successful!";
            } else {
                $errorMsg = "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $errorMsg = "Failed to prepare statement.";
        }
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
            color: #333;
        }

        .form-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 2em;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #27ae60;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
        }

        button:hover {
            background-color: #219150;
        }

        .error {
            color: red;
            font-size: 0.9em;
        }

        .success {
            color: green;
            font-size: 0.9em;
        }

        h2 {
            text-align: center;
        }
    </style>
    <script>
        function validateRegisterForm() {
            const form = document.forms["registerForm"];
            const name = form["name"].value.trim();
            const email = form["email"].value.trim();
            const password = form["password"].value.trim();
            const errorBox = document.getElementById("error");

            if (!name || !email || !password) {
                errorBox.textContent = "All fields are required.";
                return false;
            }

            errorBox.textContent = "";
            return true;
        }
    </script>
</head>
<body>
    <div class="form-container">
        <h2>Create an Account</h2>
        <?php if (!empty($successMsg)) echo "<p class='success'>$successMsg</p>"; ?>
        <?php if (!empty($errorMsg)) echo "<p class='error'>$errorMsg</p>"; ?>
        <form name="registerForm" action="" method="post" onsubmit="return validateRegisterForm()">
            <input type="text" name="name" placeholder="Full Name">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <p id="error" class="error"></p>
            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>

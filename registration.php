<?php
$name = $email = $password = $confirm_password = "";
$errors = [
    'name' => '',
    'email' => '',
    'password' => '',
    'confirm_password' => '',
    'general' => ''
];
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    $isValid = true;

    if (empty($name)) {
        $errors['name'] = "Name is required.";
        $isValid = false;
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
        $isValid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
        $isValid = false;
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
        $isValid = false;
    } elseif (strlen($password) < 8) {
        $errors['password'] = "Password must be at least 8 characters.";
        $isValid = false;
    } elseif (!preg_match('/[\W]/', $password)) { 
        $errors['password'] = "Password must contain at least one special character.";
        $isValid = false;
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
        $isValid = false;
    }

    if ($isValid) {
        $file_path = 'users.json';

        if (!file_exists($file_path)) {
            file_put_contents($file_path, json_encode([]));
        }

        $json_data = file_get_contents($file_path);
        
        if ($json_data === false) {
            $errors['general'] = "Error reading the database.";
        } else {
            $users_array = json_decode($json_data, true);
            
            if (!is_array($users_array)) {
                $users_array = [];
            }

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $new_user = [
                'name' => $name,
                'email' => $email,
                'password' => $hashed_password,
                'registered_at' => date('Y-m-d H:i:s')
            ];

            $users_array[] = $new_user;

            $json_output = json_encode($users_array, JSON_PRETTY_PRINT);

            if (file_put_contents($file_path, $json_output)) {
                $success_message = "Registration successful! User has been saved.";
                
                $name = $email = $password = $confirm_password = "";
            } else {
                $errors['general'] = "Error writing to the database. Please check file permissions.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f4; }
        .container { max-width: 500px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .error { color: red; font-size: 0.85em; margin-top: 5px; display: block; }
        .success { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb; }
        .general-error { background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; border: 1px solid #f5c6cb; }
        button { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <?php if ($success_message): ?>
        <div class="success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if ($errors['general']): ?>
        <div class="general-error"><?php echo $errors['general']; ?></div>
    <?php endif; ?>

    <form action="registration.php" method="POST">
        <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
            <span class="error"><?php echo $errors['name']; ?></span>
        </div>

        <div class="form-group">
            <label for="email">Email Address:</label>
            <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <span class="error"><?php echo $errors['email']; ?></span>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
            <span class="error"><?php echo $errors['password']; ?></span>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password">
            <span class="error"><?php echo $errors['confirm_password']; ?></span>
        </div>

        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>
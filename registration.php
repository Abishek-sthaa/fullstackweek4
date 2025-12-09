<?php

$message = "";
$color = "black";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];
    
    if ($password == $confirm) {
        
        $file = "users.json";
        
        if (!file_exists($file)) {
            file_put_contents($file, "[]");
        }
        
        $data = file_get_contents($file);
        $users = json_decode($data, true);
        
        $newUser = array(
            "name" => $name,
            "email" => $email,
            "password" => $password
        );
        
        $users[] = $newUser;
        
        file_put_contents($file, json_encode($users));
        
        $message = "Success! Welcome " . $name;
        $color = "green";
        
    } else {
        $message = "Error! Passwords do not match";
        $color = "red";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body {
            background-color: #f0f0f0;
            font-family: Arial;
            padding: 50px;
        }
        .container {
            background-color: white;
            padding: 30px;
            max-width: 400px;
            margin: 0 auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        label {
            font-weight: bold;
            color: #555;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .message {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Register</h1>
        
        <?php if ($message != ""): ?>
            <div class="message" style="color: <?php echo $color; ?>; background-color: <?php echo $color == 'green' ? '#d4edda' : '#f8d7da'; ?>;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="registration.php">
            
            <label>Name:</label>
            <input type="text" name="name" required>
            
            <label>Email:</label>
            <input type="email" name="email" required>
            
            <label>Password:</label>
            <input type="password" name="password" required>
            
            <label>Confirm Password:</label>
            <input type="password" name="confirm_password" required>
            
            <button type="submit">Register</button>
            
        </form>
    </div>
</body>
</html>
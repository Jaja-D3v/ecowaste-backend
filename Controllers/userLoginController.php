<?php

    require_once "../config/db.php";
    require_once "../models/User.php";

   

    header("Content-Type: application/json");
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');


         if ($email === "" || $password === "") {
        echo json_encode(["success" => false, "message" => "email and password required."]);
        exit;
    }

    $db = (new Database())->connect();
    $userModel = new UserModel($db);
    $user = $userModel->findByEmail($email);

    if ($user && password_verify($password, $user["password"])) {
            
        $_SESSION['user_id'] = $user["id"];
        $_SESSION['email'] = $user["email"];
        $_SESSION['role'] = $user["role"];
        $_SESSION['logged']["true"] = true;

        echo json_encode([
            "success" => true,
            "message" => "Login successful",
            "user" => [
                "id" => $user["id"],
                "fullname" => $user["full_name"],
                "email" => $user["email"],
                "role" => $user["role"],
            ]
        ]);

        }

    else {
    
   
    echo json_encode(["success" => false, "message" => "Invalid username or password."]);
}
    }

   
    
   

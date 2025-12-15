<?php     
    
    require_once "../config/db.php";
    require_once "../models/User.php";

    $db = (new Database())->connect();
    $userModel = new UserModel($db);


     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = trim($_POST['fullname'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $contact  = trim($_POST['contact'] ?? '');
            $address  = trim($_POST['address'] ?? '');

            // Simple validation
            if (empty($fullName) || empty($email) || empty($password) || empty($contact)) {
                echo "Please fill all fields.";
                return;
            }

            // Check if email already exists
            if ($userModel->findByEmail($email)) {
                echo "Email already registered.";
                return;
            }

            // Register user
            $success = $userModel->registerUser($fullName, $email, $password, $contact, $address);
            if ($success) {
                echo "Account created successfully. Pending admin approval.";
            } else {
                echo "Error creating account.";
            }
        } else {
            echo "Invalid request method.";
        }
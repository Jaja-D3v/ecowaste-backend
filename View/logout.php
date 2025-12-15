<?php
session_start();

// pang unset lahat ng session variables
$_SESSION = [];

// pang destroy ng session
session_destroy();

// dito ma reredirect sa login page pag nag logout note: nilagyan ko lang ng index.php pero pwedeng palitan 
header('content-type: application/json');
echo json_encode(["success" => true, "message" => "Logged out successfully."]);
//header('Location: index.php');
exit();

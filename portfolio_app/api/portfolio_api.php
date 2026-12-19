<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Include database connection and your profile class
include_once 'database.php';
include_once '../class/portfolio.php';

$database = new Database();
$db = $database->getConnection();

// Instantiate the Profile class once
$profileObj = new Profile($db);

// Check if the request is a GET (fetching data) or a POST (saving changes)
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // --- FETCH DATA LOGIC ---
    if ($profileObj->profile_data || $profileObj->contact_data) {
        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "data" => [
                "profile" => $profileObj->profile_data,
                "contact" => $profileObj->contact_data,
                "skills" => $profileObj->skills_data,
            ]
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            "status" => "error",
            "message" => "No data found."
        ]);
    }
} 
elseif ($method === 'POST') {
    // --- SAVE / UPDATE DATA LOGIC ---
    $data = [
        'full_name'    => trim($_POST['full_name'] ?? ''),
        'age'          => filter_var($_POST['age'], FILTER_VALIDATE_INT),
        'occupation'   => trim($_POST['occupation'] ?? ''),
        'course_year'  => trim($_POST['course_year'] ?? ''),
        'email'        => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
        'phone_number' => trim($_POST['phone_number'] ?? ''),
        'programming'  => trim($_POST['programming'] ?? ''),
        'databases'    => trim($_POST['databases'] ?? ''),
        'web_design'   => trim($_POST['web_design'] ?? '')
    ];
// Call the update method inside your Profile class
    if ($profileObj->updatePortfolio($data)) {
        header("Location: ../myportfolio/index.php?status=success");
        exit();
    } else {
        // CHANGE THIS PART TO SEE THE REAL ERROR INSTEAD OF REDIRECTING
        echo "Database Update Failed! Check your table and column names.";
        exit();
    }
}

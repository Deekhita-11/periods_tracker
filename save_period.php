<?php

session_start();

include 'db_connect.php';


header('Content-Type: application/json');


if (!isset($_SESSION["user_id"])) {
  
    echo json_encode(["status" => "error", "message" => "Not logged in."]);
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    $user_id  = $_SESSION["user_id"];           // Get user ID from session
    $duration = intval($_POST["duration"]);       // Period duration (3, 5, or 7 days)
    $start    = $_POST["start_date"];            // Start date (e.g., "2026-03-10")

   
    if ($duration <= 0 || $start == "") {
        echo json_encode(["status" => "error", "message" => "Invalid data."]);
        exit();
    }

    
    $start_date = new DateTime($start);


    $end_date = clone $start_date;  
    $end_date->modify("+" . ($duration - 1) . " days");

   
    $next_period_date = clone $start_date;
    $next_period_date->modify("+21 days");

    $start_str = $start_date->format("Y-m-d");
    $end_str   = $end_date->format("Y-m-d");
    $next_str  = $next_period_date->format("Y-m-d");

    $query = "INSERT INTO periods (user_id, period_duration, start_date, end_date, next_period_date) VALUES (?, ?, ?, ?, ?)";
    $stmt  = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "iisss", $user_id, $duration, $start_str, $end_str, $next_str);



    if (mysqli_stmt_execute($stmt)) {
    
        echo json_encode([
            "status"      => "success",
            "start_date"  => $start_date->format("d M Y"),   // e.g., "10 Mar 2026"
            "end_date"    => $end_date->format("d M Y"),      // e.g., "16 Mar 2026"
            "next_period" => $next_period_date->format("d M Y") // e.g., "31 Mar 2026"
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to save data."]);
    }

} else {
    
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>

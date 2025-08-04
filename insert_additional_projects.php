<?php
include 'db_connection.php';

// =============================
// Project 8: In Progress
// =============================
$client_name = "Ruwan Perera";
$project_title = "Modern Rooftop Lounge";
$description = "A contemporary rooftop lounge in Colombo designed for a corporate office, featuring modular seating, smart lighting, and a green wall. The project is currently in the implementation phase, focusing on sustainable materials and energy-efficient features.";
$start_date = "2025-06-01";
$end_date = NULL; // Not completed yet
$status = "In Progress";
$created_at = date("Y-m-d H:i:s");
$engineer_id = 3;

$sql = "INSERT INTO projects (client_name, project_title, description, start_date, end_date, status, created_at, engineer_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssi", $client_name, $project_title, $description, $start_date, $end_date, $status, $created_at, $engineer_id);
$stmt->execute();
$stmt->close();

// =============================
// Project 9: Pending
// =============================
$client_name = "Shanika Fernando";
$project_title = "Edible School Garden";
$description = "A pending project to create an edible garden for a primary school in Gampaha, aiming to teach children about sustainable agriculture and healthy eating. Awaiting final client approval.";
$start_date = NULL;
$end_date = NULL;
$status = "Pending";
$created_at = date("Y-m-d H:i:s");
$engineer_id = 5;

$sql = "INSERT INTO projects (client_name, project_title, description, start_date, end_date, status, created_at, engineer_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssi", $client_name, $project_title, $description, $start_date, $end_date, $status, $created_at, $engineer_id);
$stmt->execute();
$stmt->close();

// =============================
// Project 10: Pending
// =============================
$client_name = "Nadeesha Jayawardena";
$project_title = "Rainwater Harvesting Garden";
$description = "A pending residential project in Matara to design a home garden with integrated rainwater harvesting and native plantings. Awaiting engineering site survey.";
$start_date = NULL;
$end_date = NULL;
$status = "Pending";
$created_at = date("Y-m-d H:i:s");
$engineer_id = 1;

$sql = "INSERT INTO projects (client_name, project_title, description, start_date, end_date, status, created_at, engineer_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssi", $client_name, $project_title, $description, $start_date, $end_date, $status, $created_at, $engineer_id);
$stmt->execute();
$stmt->close();

$conn->close();

// =============================
// Sinhala Explanation
// =============================
/*
මෙම කේතය තුළ ව්‍යාපෘති තුනක් (In Progress එකක්, Pending දෙකක්) projects වගුවට එකතු කරයි.\n\n- Modern Rooftop Lounge: ක්‍රියාත්මක වෙමින් පවතින ව්‍යාපෘතියක් (In Progress)\n- Edible School Garden: අනුමැතිය සඳහා බලාපොරොත්තු වන ව්‍යාපෘතියක් (Pending)\n- Rainwater Harvesting Garden: ඉංජිනේරු පරීක්ෂාව සඳහා බලාපොරොත්තු වන ව්‍යාපෘතියක් (Pending)\n\nඅදාළ තොරතුරු (client name, project title, description, ආරම්භ දිනය, අවසන් දිනය, තත්ත්වය, නිර්මාණය කළ දිනය, engineer id) projects වගුවට INSERT කරයි.
*/

<?php
include 'db_connection.php';

// =============================
// ව්‍යාපෘති විස්තර (Project Details)
// =============================
$client_name = "Kasun Jayasinghe"; // client Name
$project_title = "Vertical Balcony Oasis"; // Project Title
$description = "This innovative balcony transformation converted a cramped 50 sq ft urban space into a multifunctional green retreat. The client wanted a solution that would provide privacy, greenery, dining space, and storage without feeling cluttered in their high-rise apartment.\n\nSpace-Saving Features:\n- Modular vertical planters with automatic watering system\n- Foldable teak furniture that converts from seating to dining\n- Dwarf fruit trees (Mango and Lime varieties) in self-watering pots\n- Living privacy screen with climbing jasmine and arrowhead vines\n- Hidden storage compartments under seating\n- Space-efficient herb garden with 12 culinary varieties\n- LED strip lighting for evening ambiance\n\nDesign Challenge:\nThe main challenge was creating multiple functional zones in such limited space while maintaining an open feel. We used a 3D modeling tool to test different layouts virtually before implementation. The final design maximizes vertical space while keeping 60% of floor area clear for movement.";
$start_date = "2024-05-01"; // (Assumed start date)
$end_date = "2024-05-31";   // (Assumed end date)
$status = "Completed"; // Status
$created_at = date("Y-m-d H:i:s"); // Current timestamp
$engineer_id = 4; // Engineer 4 (Dinesh Rathnayake)

// =============================
// දත්ත සමුදායට ඇතුළත් කිරීම (Insert into DB)
// =============================
$sql = "INSERT INTO projects (client_name, project_title, description, start_date, end_date, status, created_at, engineer_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssi", $client_name, $project_title, $description, $start_date, $end_date, $status, $created_at, $engineer_id);

if ($stmt->execute()) {
    echo "\u0dc0\u0dca\u0dc3\u0dbb\u0dca\u0db4\u0dca\u0dbb\u0dd2\u0dad\u0dd2\u0dba \u0dc3\u0dcf\u0dbb\u0dca\u0dad\u0dca\u0d9a\u0dc0 \u0dc0\u0dd2\u0dc3\u0dca\u0dad\u0dbb\u0dca \u0d85\u0dad\u0dd4\u0dbd\u0dca\u0dad\u0dca \u0d9a\u0dbb\u0db1 \u0dbd\u0dd2\u0da9\u0dd2!"; // ව්‍යාපෘතිය සාර්ථකව ඇතුළත් කරන ලදී!
} else {
    echo "\u0da9\u0ddd\u0dc2\u0da7\u0dca\u0da7\u0dca\u0d9a\u0dca: " . $stmt->error; // දෝෂයක්
}

$stmt->close();
$conn->close();
?>

<!--
=============================
මෙම කේතය කරන්නේ මොකද්ද?
=============================
මෙය projectdetails5.php හි පෙන්වන ව්‍යාපෘති විස්තර (client name, project title, description, ආරම්භ දිනය, අවසන් දිනය, තත්ත්වය, නිර්මාණය කළ දිනය, engineer id) projects වගුවට MySQL දත්ත සමුදාය තුළට ඇතුළත් කරයි. ඔබට අවශ්‍ය නම්, ඉහත විස්තර වෙනස් කරගත හැක.\n\nමෙය ක්‍රියාත්මක කිරීමෙන් පසු, ව්‍යාපෘතිය සාර්ථකව දත්ත සමුදායට ඇතුළත් වීමේ පණිවිඩයක් පෙන්වයි. දෝෂයක් ඇතිවුවහොත්, එයද පෙන්වයි.
-->

<?php
include 'db_connection.php';

// =============================
// ව්‍යාපෘති විස්තර (Project Details)
// =============================
$client_name = "Dilini Weerasinghe"; // client Name
$project_title = "Tiny Courtyard Makeover"; // Project Title
$description = "This innovative courtyard transformation in Kandy turned a cramped 10'x10' space into a visually expansive retreat. Using clever optical illusions and multifunctional elements, we created a courtyard that feels twice its actual size while providing all the benefits of a traditional garden.\n\nSpace-Enhancing Features:\n- Strategic mirror placement to create depth and reflect greenery\n- Tiered planting with dwarf varieties at different heights\n- Convertible bench that transforms into dining for four\n- Miniature recirculating water feature with vertical flow\n- Diagonal pattern paving to elongate sight lines\n- Light-colored materials to enhance brightness\n- Climbing plants on vertical surfaces to draw the eye upward\n\nDesign Approach:\nOur team employed several visual tricks to maximize the perception of space. The mirrored wall reflects both the greenery and sky, creating an illusion of extended depth. Multilevel planting adds dimension without consuming floor space, while the diagonal layout makes the area appear larger. The water feature provides ambient sound that enhances the sense of tranquility in this compact urban oasis.";
$start_date = "2024-04-01"; // (Assumed start date)
$end_date = "2024-04-30";   // (Assumed end date)
$status = "Completed"; // Status
$created_at = date("Y-m-d H:i:s"); // Current timestamp
$engineer_id = 1; // Engineer 1 (Nimali Perera)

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
මෙය projectdetails6.php හි පෙන්වන ව්‍යාපෘති විස්තර (client name, project title, description, ආරම්භ දිනය, අවසන් දිනය, තත්ත්වය, නිර්මාණය කළ දිනය, engineer id) projects වගුවට MySQL දත්ත සමුදාය තුළට ඇතුළත් කරයි. ඔබට අවශ්‍ය නම්, ඉහත විස්තර වෙනස් කරගත හැක.\n\nමෙය ක්‍රියාත්මක කිරීමෙන් පසු, ව්‍යාපෘතිය සාර්ථකව දත්ත සමුදායට ඇතුළත් වීමේ පණිවිඩයක් පෙන්වයි. දෝෂයක් ඇතිවුවහොත්, එයද පෙන්වයි.
-->

<?php
include 'db_connection.php';

// =============================
// ව්‍යාපෘති විස්තර (Project Details)
// =============================
$client_name = "Nimal Perera"; // client Name
$project_title = "Storefront Greenery"; // Project Title
$description = "This boutique storefront in Negombo's historic district was transformed with a seasonal greenery installation that complements the brand's aesthetic while providing a welcoming entrance for customers. The design incorporates low-maintenance succulents and custom planters that align with the store's color scheme.\n\nDesign Features:\n- Drought-resistant succulent arrangements for low water usage\n- Custom-designed planters matching the boutique's brand colors\n- Modular system allowing for easy seasonal rotation of plants\n- Integrated lighting to highlight the greenery during evening hours\n- Native plant species selected for resilience in coastal climate\n- Self-watering system for minimal maintenance requirements\n- Symmetrical design that complements the colonial architecture\n\nSeasonal Rotation System:\nThe design features a unique rotation system that allows the store to change its look with the seasons. During the dry season, we feature silver-toned succulents and cacti, while the monsoon season brings lush ferns and tropical foliage. The modular planters make these transitions quick and effortless for the store staff.";
$start_date = "2024-03-01"; // (Assumed start date)
$end_date = "2024-04-31";   // (Assumed end date)
$status = "Completed"; // Status
$created_at = date("Y-m-d H:i:s"); // Current timestamp
$engineer_id = 2; // Engineer 2 (Sanath Fernando)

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
මෙය projectdetails7.php හි පෙන්වන ව්‍යාපෘති විස්තර (client name, project title, description, ආරම්භ දිනය, අවසන් දිනය, තත්ත්වය, නිර්මාණය කළ දිනය, engineer id) projects වගුවට MySQL දත්ත සමුදාය තුළට ඇතුළත් කරයි. ඔබට අවශ්‍ය නම්, ඉහත විස්තර වෙනස් කරගත හැක.\n\nමෙය ක්‍රියාත්මක කිරීමෙන් පසු, ව්‍යාපෘතිය සාර්ථකව දත්ත සමුදායට ඇතුළත් වීමේ පණිවිඩයක් පෙන්වයි. දෝෂයක් ඇතිවුවහොත්, එයද පෙන්වයි.
-->

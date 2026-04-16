<?php
// Database connection
$host = "localhost";
$user = "root";  // Change if needed
$pass = "";      // Change if needed
$dbname = "warehouse_management";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch project data, excluding the unwanted total_qty value (16,911,486)
$sql = "SELECT project, SUM(qty_goods) AS total_qty 
        FROM pct_packing_details 
        WHERE project IS NOT NULL AND project != '' 
        GROUP BY project 
        HAVING total_qty != 16911486";

$result = $conn->query($sql);

$projects = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $projects[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Containers</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: "Poppins", Arial, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        h2 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
            text-transform: uppercase;
            font-weight: bold;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            max-width: 1200px;
        }
        .project-box {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 4px 4px 15px rgba(0, 0, 0, 0.2);
            width: 250px;
            text-align: center;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }
        .project-box:hover {
            transform: translateY(-5px);
            box-shadow: 6px 6px 20px rgba(0, 0, 0, 0.3);
        }
        .project-box h3 {
            font-size: 18px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .project-box p {
            font-size: 16px;
            font-weight: bold;
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <h2>Project-wise Containers</h2>
    <div class="container">
        <?php foreach ($projects as $project): ?>
            <div class="project-box">
                <h3><?php echo htmlspecialchars($project['project']); ?></h3>
                <p>(<?php echo number_format($project['total_qty']); ?>)</p>
            </div>
        <?php endforeach; ?>
    </div>

</body>
</html>

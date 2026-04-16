<?php
// PHP code for database connection and data fetching
$host = 'localhost'; // Database host
$dbname = 'daman'; // Database name
$username = 'root'; // Database username
$password = ''; // Database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch data from the sales table
    $stmt = $pdo->query("SELECT * FROM sales");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Data with Chart</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* General Page Styling */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 20px;
            background: #f5f7fa;
            text-align: center;
        }

        h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 20px;
        }

        /* Table Styling */
        table {
            width: 100%;
            max-width: 900px;
            margin: auto;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #007BFF;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #e9f5ff;
            cursor: pointer;
        }

        /* Chart Container */
        .chart-container {
            width: 90%;
            max-width: 800px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        canvas {
            max-width: 100%;
        }
    </style>
</head>
<body>

    <h1>Sales Data</h1>

    <!-- Table displaying sales data -->
    <table id="salesTable">
        <thead>
            <tr>
                <th>Sr. No</th>
                <th>Material</th>
                <th>Quantity</th>
                <th>Location</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($data as $row) {
                echo "<tr>
                        <td>{$row['srno']}</td>
                        <td>{$row['material']}</td>
                        <td>{$row['quanty']}</td>
                        <td>{$row['location']}</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Chart container -->
    <div class="chart-container">
        <canvas id="salesChart"></canvas>
    </div>

    <script>
        // Convert PHP data to JavaScript format
        let salesData = <?php echo json_encode($data); ?>;
        
        // Extract material names and quantities
        let materials = salesData.map(item => item.material);
        let quantities = salesData.map(item => item.quanty);

        // Create the chart with improved styling
        let ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar', // Change to 'line', 'pie', etc.
            data: {
                labels: materials,
                datasets: [{
                    label: 'Quantity Sold',
                    data: quantities,
                    backgroundColor: ['rgba(255, 99, 132, 0.6)', 'rgba(54, 162, 235, 0.6)', 'rgba(255, 206, 86, 0.6)', 'rgba(75, 192, 192, 0.6)', 'rgba(153, 102, 255, 0.6)'],
                    borderColor: ['rgba(255, 99, 132, 1)', 'rgba(54, 162, 235, 1)', 'rgba(255, 206, 86, 1)', 'rgba(75, 192, 192, 1)', 'rgba(153, 102, 255, 1)'],
                    borderWidth: 1,
                    borderRadius: 5,
                    hoverBackgroundColor: 'rgba(255, 159, 64, 0.8)',
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            color: '#333',
                            font: {
                                size: 14
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#333' },
                        grid: { display: false }
                    },
                    y: {
                        ticks: { color: '#333', beginAtZero: true },
                        grid: { color: 'rgba(200, 200, 200, 0.3)' }
                    }
                }
            }
        });
    </script>

</body>
</html>

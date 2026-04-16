<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "daman";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handling the data fetch if dates are provided
$data = [];
$labels = [];
$dispatchedQuantities = [];

if (isset($_GET['from_date']) && isset($_GET['to_date'])) {
    $fromDate = $_GET['from_date'];
    $toDate = $_GET['to_date'];

    // SQL query to fetch data from the table
    $sql = "SELECT dispatch_date, qty_dispatched FROM dispatch_record WHERE dispatch_date BETWEEN ? AND ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $fromDate, $toDate);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch all the records
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
        $labels[] = $row['dispatch_date'];
        $dispatchedQuantities[] = (int)$row['qty_dispatched'];
    }
}

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Date Range Data Fetch</title>

    <style>
        /* General Styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fa;
            margin: 0;
            padding: 0;
            color: #444;
        }

        h2 {
            text-align: center;
            margin-top: 20px;
            color: #333;
            font-size: 1.5rem; /* Reduced font size */
            font-weight: bold;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: #ffffff;
            padding: 10px 20px; /* Reduced padding */
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin: 30px auto;
            width: 450px; /* Reduced width */
        }

        label {
            margin: 8px 0;
            font-size: 1rem;
            color: #333;
        }

        input[type="date"] {
            width: 100%;
            padding: 8px; /* Reduced padding */
            margin: 8px 0 16px; /* Reduced margin */
            font-size: 0.9rem; /* Reduced font size */
            border: 1px solid #ddd;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        input[type="date"]:focus {
            border-color: #28a745;
            box-shadow: 0 0 5px rgba(40, 167, 69, 0.5);
        }

        button {
            padding: 10px 20px; /* Reduced padding */
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem; /* Reduced font size */
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        button:hover {
            background-color: #218838;
        }

        .clear-btn {
            background-color: #e0e0e0;
            color: #333;
            margin-left: 10px; /* Adjusted to place beside Submit */
        }

        .clear-btn:hover {
            background-color: #ccc;
        }

        /* Table Styling */
        table {
            width: 70%; /* Reduced width */
            margin: 40px auto;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        th, td {
            padding: 8px; /* Reduced padding */
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-size: 0.9rem; /* Reduced font size */
        }

        th {
            background-color: #28a745;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .no-data {
            text-align: center;
            font-style: italic;
            color: #888;
        }

        /* Canvas for Chart */
        #myChart {
            width: 70%; /* Reduced width */
            height: 300px; /* Reduced height */
            margin: 40px auto;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            form {
                width: 90%;
                padding: 20px;
            }

            table {
                width: 100%;
                margin: 20px auto;
            }

            #myChart {
                width: 100%;
                height: 250px; /* Adjusted for mobile */
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        function clearData() {
            // Reset the date fields to empty
            document.getElementById('from_date').value = '';
            document.getElementById('to_date').value = '';

            // Optionally, reload the page to clear any data
            window.location.href = window.location.href.split('?')[0];
        }
    </script>

</head>
<body>

    <h2>Select Date Range</h2>

    <form method="get" onsubmit="return validateDates()">
        <label for="from_date">From Date: </label>
        <input type="date" id="from_date" name="from_date" required><br>

        <label for="to_date">To Date: </label>
        <input type="date" id="to_date" name="to_date" required><br>

        <button type="submit">Submit</button>
        <button type="button" class="clear-btn" onclick="clearData()">Clear</button>
    </form>

    
    <table id="data-table">
        <thead>
            <tr>
                <th>Dispatch Date</th>
                <th>Quantity Dispatched</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($data) > 0) {
                foreach ($data as $row) {
                    echo "<tr>";
                    echo "<td>" . $row['dispatch_date'] . "</td>";
                    echo "<td>" . $row['qty_dispatched'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='2' class='no-data'>No data found for the selected range</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Chart.js Column Chart -->
    <canvas id="myChart"></canvas>

    <script>
        // Fetch the data from PHP and pass it to JavaScript
        var labels = <?php echo json_encode($labels); ?>;
        var dispatchedQuantities = <?php echo json_encode($dispatchedQuantities); ?>;

        // Create gradient for bars
        var ctx = document.getElementById('myChart').getContext('2d');
        var gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(40, 167, 69, 0.6)'); // Start green
        gradient.addColorStop(1, 'rgba(0, 123, 255, 0.6)'); // End blue

        // Create the chart
        var myChart = new Chart(ctx, {
            type: 'bar', // Column chart type
            data: {
                labels: labels,
                datasets: [{
                    label: 'Quantity Dispatched',
                    data: dispatchedQuantities,
                    backgroundColor: gradient,
                    borderColor: 'rgba(0, 123, 255, 1)', // Blue border for better contrast
                    borderWidth: 1,
                    hoverBackgroundColor: 'rgba(255, 159, 64, 0.6)', // Orange color on hover
                    hoverBorderColor: 'rgba(255, 159, 64, 1)',
                    barThickness: 40 // Adjusted bar thickness
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        bodyColor: '#fff',
                        borderColor: 'rgba(255, 255, 255, 0.2)',
                        borderWidth: 1,
                        titleFont: {
                            size: 16,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 14
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Dispatch Date',
                            font: {
                                size: 14,
                                weight: 'bold'
                            },
                            color: '#333'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Quantity Dispatched',
                            font: {
                                size: 14,
                                weight: 'bold'
                            },
                            color: '#333'
                        },
                        beginAtZero: true
                    }
                },
                elements: {
                    bar: {
                        borderRadius: 5, // Rounded corners for the bars
                    }
                }
            }
        });
    </script>

</body>
</html>

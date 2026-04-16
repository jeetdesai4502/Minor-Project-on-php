<?php
// Include PhpSpreadsheet library
require 'vendor/autoload.php'; // Ensure that PhpSpreadsheet is installed via Composer

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Database connection
$host = "localhost";
$user = "root"; // Replace with your MySQL username
$pass = ""; // Replace with your MySQL password
$dbname = "daman"; // Replace with your database name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data by date (API endpoint)
if (isset($_GET['date']) && $_GET['action'] == 'fetch') {
    $date = $_GET['date'];
    $query = "SELECT * FROM dispatch_record WHERE dispatch_date = '$date'";
    $result = $conn->query($query);

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

// Export data to Excel (API endpoint)
if (isset($_GET['date']) && $_GET['action'] == 'export') {
    $date = $_GET['date'];
    $query = "SELECT * FROM dispatch_record WHERE dispatch_date = '$date'";
    $result = $conn->query($query);

    // Create new Spreadsheet
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set header columns
    $columns = ['ID', 'Part No', 'Location', 'Qty Goods', 'Description of Goods', 'Qty Dispatched', 'Remaining Qty', 'Dispatch Date'];
    $columnIndex = 1;
    foreach ($columns as $col) {
        $sheet->setCellValue(chr(64 + $columnIndex) . '1', $col); // Use column letter
        $columnIndex++;
    }

    // Write data rows
    $rowNum = 2;
    while ($row = $result->fetch_assoc()) {
        $sheet->setCellValue('A' . $rowNum, $row['id']);
        $sheet->setCellValue('B' . $rowNum, $row['part_no']);
        $sheet->setCellValue('C' . $rowNum, $row['location']);
        $sheet->setCellValue('D' . $rowNum, $row['qty_goods']);
        $sheet->setCellValue('E' . $rowNum, $row['description_of_goods']);
        $sheet->setCellValue('F' . $rowNum, $row['qty_dispatched']);
        $sheet->setCellValue('G' . $rowNum, $row['remaining_qty']);
        $sheet->setCellValue('H' . $rowNum, $row['dispatch_date']);
        $rowNum++;
    }

    // Set the headers to download the file
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="dispatch_data_' . $date . '.xlsx"');
    header('Cache-Control: max-age=0');

    // Write the spreadsheet to output
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dispatch Records</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
        }
        input[type="date"], button {
            padding: 10px;
            margin: 10px;
            font-size: 16px;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Dispatch Records</h1>
    <input type="date" id="dispatchDate">
    <button onclick="fetchData()">Fetch Data</button>
    <button onclick="exportToExcel()">Export to Excel</button>
    
    <table id="dataTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Part No</th>
                <th>Location</th>
                <th>Qty Goods</th>
                <th>Description of Goods</th>
                <th>Qty Dispatched</th>
                <th>Remaining Qty</th>
                <th>Dispatch Date</th>
            </tr>
        </thead>
        <tbody>
            <!-- Data will be inserted here -->
        </tbody>
    </table>
</div>

<script>
function fetchData() {
    const date = document.getElementById('dispatchDate').value;
    if (!date) {
        alert('Please select a date!');
        return;
    }
    
    // Clear previous data in the table
    const tableBody = document.getElementById('dataTable').getElementsByTagName('tbody')[0];
    tableBody.innerHTML = ''; 

    // Fetch data from the backend
    fetch(`debug.php?date=${date}&action=fetch`)
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="8" style="text-align:center;">No data found for the selected date.</td></tr>';
                return;
            }

            // Populate the table with the fetched data
            data.forEach(row => {
                const newRow = tableBody.insertRow();
                newRow.innerHTML = ` 
                    <td>${row.id}</td>
                    <td>${row.part_no}</td>
                    <td>${row.location}</td>
                    <td>${row.qty_goods}</td>
                    <td>${row.description_of_goods}</td>
                    <td>${row.qty_dispatched}</td>
                    <td>${row.remaining_qty}</td>
                    <td>${row.dispatch_date}</td>
                `;
            });
        })
        .catch(error => console.error('Error:', error));
}

function exportToExcel() {
    const date = document.getElementById('dispatchDate').value;
    if (!date) {
        alert('Please select a date!');
        return;
    }

    window.location.href = `debug.php?date=${date}&action=export`;
}
</script>

</body>
</html>

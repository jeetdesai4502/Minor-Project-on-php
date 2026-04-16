<?php
require 'src/Spout/Autoloader/autoload.php'; // Load Spout library

use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;
use Box\Spout\Writer\Common\Creator\WriterEntityFactory as WriterEntityFactoryXLSX;

// MySQL Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "warhouse";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['excel_file'])) {
    // Get file info
    $fileTmpName = $_FILES['excel_file']['tmp_name'];
    $fileName = $_FILES['excel_file']['name'];

    // Read the Excel file using Spout
    $reader = ReaderEntityFactory::createXLSXReader();
    $reader->open($fileTmpName);
    
    foreach ($reader->getSheetIterator() as $sheet) {
        // Skip the first row (header row)
        $firstRow = true;

        // Read each row and insert into the database
        foreach ($sheet->getRowIterator() as $row) {
            if ($firstRow) {
                $firstRow = false; // Skip header row
                continue;
            }
            
            $cells = $row->getCells();
            if ($cells) {
                // Convert DateTime to string if applicable
                $partno = $cells[0]->getValue();
                $planned_date = $cells[1]->getValue();
                if ($planned_date instanceof DateTime) {
                    $planned_date = $planned_date->format('Y-m-d');
                }
                $planned_quantity = $cells[2]->getValue();
                $sent = $cells[3]->getValue();
                $unissued_quantity = $cells[4]->getValue();
                $warehouse_manager = $cells[5]->getValue();

                // Insert into database
                $sql = "INSERT INTO uplode_dispatch_record (partno, planned_date, planned_quantity, sent, unissued_quantity, warehouse_manager) 
                        VALUES ('$partno', '$planned_date', '$planned_quantity', '$sent', '$unissued_quantity', '$warehouse_manager')";
                $conn->query($sql);
            }
        }
    }

    $reader->close();
    echo "<script>alert('Data uploaded successfully.');</script>";
}

if (isset($_GET['download_sample'])) {
    // Create and download sample Excel file
    $writer = WriterEntityFactoryXLSX::createXLSXWriter();
    $writer->openToBrowser('sample_dispatch_record.xlsx');
    
    // Header row for sample Excel
    $headerRow = WriterEntityFactoryXLSX::createRowFromArray([
        'partno', 
        'planned_date', 
        'planned_quantity', 
        'sent', 
        'unissued_quantity', 
        'warehouse_manager'
    ]);
    $writer->addRow($headerRow);

    // Add sample data (you can add more rows if needed)
    $sampleRow = WriterEntityFactoryXLSX::createRowFromArray([
        
    ]);
    $writer->addRow($sampleRow);

    $writer->close();
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Dispatch Record</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
            text-align: center;
        }
        h2 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }
        input[type="file"] {
            margin: 15px 0;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 100%;
            box-sizing: border-box;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 25px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #45a049;
        }
        .download-btn {
            background-color: #007bff;
            margin-top: 20px;
        }
        .download-btn:hover {
            background-color: #0056b3;
        }
        .error-popup {
            display: none;
            background-color: #f44336;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Upload Dispatch Record (Excel)</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="file" name="excel_file" accept=".xlsx" required>
            <br>
            <button type="submit">Upload Excel File</button>
        </form>
        <br>
        <a href="?download_sample=true">
            <button class="download-btn">Download Sample Excel Sheet</button>
        </a>
        <div class="error-popup" id="errorPopup">
            Invalid format! Please update the file format according to the sample.
        </div>
    </div>

</body>
</html>

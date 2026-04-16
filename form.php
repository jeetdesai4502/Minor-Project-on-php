<?php
// Database connection
$servername = "localhost"; // MySQL server
$username = "root"; // MySQL username
$password = ""; // MySQL password
$dbname = "test"; // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission and store data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ensure the file is uploaded properly
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $fileTmpPath = $_FILES['photo']['tmp_name'];
        $fileName = $_FILES['photo']['name'];
        $fileSize = $_FILES['photo']['size'];
        $fileType = $_FILES['photo']['type'];

        // Define file upload directory
        $uploadDir = 'uploads/';
        $filePath = $uploadDir . basename($fileName);

        // Move the uploaded file to the server
        if (move_uploaded_file($fileTmpPath, $filePath)) {
            // Insert into database with file path
            $stmt = $conn->prepare("INSERT INTO certi_docs (document_name, purpose, certificate_number, agency, verified_person, examine_date, due_date, remark, certificate_photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssss", $_POST['documentName'], $_POST['purpose'], $_POST['certificateNumber'], $_POST['agency'], $_POST['verifiedPerson'], $_POST['examineDate'], $_POST['dueDate'], $_POST['remark'], $filePath);

            if ($stmt->execute()) {
                echo "Data inserted successfully!";
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "File upload failed.";
        }
    } else {
        // Insert into database without file
        $stmt = $conn->prepare("INSERT INTO certi_docs (document_name, purpose, certificate_number, agency, verified_person, examine_date, due_date, remark) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $_POST['documentName'], $_POST['purpose'], $_POST['certificateNumber'], $_POST['agency'], $_POST['verifiedPerson'], $_POST['examineDate'], $_POST['dueDate'], $_POST['remark']);

        if ($stmt->execute()) {
            echo "Data inserted successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    $conn->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legal Document Form</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 900px;
            margin:auto;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            background: #ff5722;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #e64a19;
        }
        .heading {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: auto;
        }
        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
            input, button {
                font-size: 14px;
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="heading">Legal Documentation Form</h2>
        <form id="documentForm" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Document Name</label>
                <input type="text" id="documentName" name="documentName" required>
            </div>
            <div class="form-group">
                <label>Purpose</label>
                <input type="text" id="purpose" name="purpose" required>
            </div>
            <div class="form-group">
                <label>Certificate Number</label>
                <input type="text" id="certificateNumber" name="certificateNumber" required>
            </div>
            <div class="form-group">
                <label>Agency</label>
                <input type="text" id="agency" name="agency" required>
            </div>
            <div class="form-group">
                <label>Verified Person</label>
                <input type="text" id="verifiedPerson" name="verifiedPerson" required>
            </div>
            <div class="form-group">
                <label>Examine Date</label>
                <input type="date" id="examineDate" name="examineDate" required>
            </div>
            <div class="form-group">
                <label>Due Date</label>
                <input type="date" id="dueDate" name="dueDate" required>
            </div>
            <div class="form-group">
                <label>Remark</label>
                <input type="text" id="remark" name="remark">
            </div>
            <div class="form-group">
                <label>Upload Certificate Photo</label>
                <input type="file" id="photo" name="photo" accept="image/*" required>
            </div>
            <button type="submit">Submit</button>
        </form>
        <button id="downloadPdf" style="margin-top: 10px; display: none;">Download PDF</button>
    </div>

    <script>
        document.getElementById('documentForm').addEventListener('submit', function(event) {
            event.preventDefault();

            // Prepare form data
            const formData = new FormData(document.getElementById('documentForm'));

            // Send the data via AJAX to store in the database and generate PDF
            const xhr = new XMLHttpRequest();
            xhr.open("POST", window.location.href, true);

            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    alert("Data submitted successfully!");
                    document.getElementById('downloadPdf').style.display = 'block';
                }
            };
            xhr.send(formData);
        });

        document.getElementById('downloadPdf').addEventListener('click', function() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            doc.text("Legal Document Report", 20, 10);

            let data = [
                ["Document Name", document.getElementById('document_name').value],
                ["Purpose", document.getElementById('purpose').value],
                ["Certificate Number", document.getElementById('certificate_number').value],
                ["Agency", document.getElementById('agency').value],
                ["Verified Person", document.getElementById('verified_person').value],
                ["Examine Date", document.getElementById('examine_date').value],
                ["Due Date", document.getElementById('due_date').value],
                ["Remark", document.getElementById('remark').value]
            ];

            data.forEach((item, index) => {
                doc.text(`${item[0]}: ${item[1]}`, 20, 20 + (index * 10));
            });

            const file = document.getElementById('photo').files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = new Image();
                    img.src = event.target.result;
                    img.onload = function() {
                        doc.addImage(img, 'JPEG', 20, 100, 100, 100);
                        doc.save("Certificate_Report.pdf");
                    };
                };
                reader.readAsDataURL(file);
            } else {
                doc.save("Certificate_Report.pdf");
            }
        });
    </script>
</body>
</html>

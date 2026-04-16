<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "daman");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

include 'header.php';
include "navigation.php";

// Handling form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = date("Y-m-d"); // System date
    $username = $_POST['username'];
    $department = $_POST['department'];
    $wh = $_POST['wh'];
    $workshop = $_POST['workshop'];
    $pc_code = $_POST['pc_code'];
    $asset_code = $_POST['asset_code'];
    $problem_type = $_POST['problem_type'];
    $description = $_POST['description'];
    $details = $_POST['details'];

    // Generate ID in format YYMMDDSRNO
    $datePart = date("ymd");

    // Get the last serial number for the same day
    $sql = "SELECT COUNT(*) AS sr_no FROM complaints WHERE date = '$date'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $sr_no = str_pad($row['sr_no'] + 1, 2, "0", STR_PAD_LEFT);
    
    $id = $datePart . $sr_no;

    // Insert into database
    $sql = "INSERT INTO complaints (id, date, username, department, wh, workshop, pc_code, asset_code, problem_type, description, details) 
            VALUES ('$id', '$date', '$username', '$department', '$wh', '$workshop', '$pc_code', '$asset_code', '$problem_type', '$description', '$details')";

    if ($conn->query($sql) === TRUE) {
        $message = "Complaint submitted successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Complaint Form</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .containers { width: 50%; background: #fff; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); border-radius: 5px; padding: 50px; margin: auto; }
        h2 { text-align: center; color: #333; }
        label { font-weight: bold; margin-top: 10px; }
        input, select, textarea { padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; width: 90%; }
        button { margin-top: 15px; padding: 10px; background: rgb(34, 80, 13); color: white; border: none; cursor: pointer; font-size: 16px; border-radius: 4px; width: 90%; }
        button:hover { background: #0056b3; }
        .message { text-align: center; margin-top: 10px; font-size: 18px; color: green; }
    </style>
</head>
<body>

<div class="containers">
    <h2>IT Complaint Form</h2>
    <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>
    
    <form method="POST">
        <label for="date">Date:</label>
        <input type="date" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" readonly>

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="department">Department:</label>
        <select id="department" name="department" required>
        <option value="|--select --|"></option>
            <option value="AMS">AMS</option>
            <option value="Admin and Safety">Admin and Safety</option>
            <option value="HR">HR</option>
            <option value="IT WH">IT</option>
            <option value="Engineering">Engineering</option>
            <option value="Operation">Operation</option>
            <option value="Quality">Quality</option>
            <option value="PMC">PMC</option>
            <option value="Purchas">Purchas</option>
            <option value="Production">Production</option> 
            <option value="Warehouse">Warehouse</option>    
        </select>

        <label for="wh">Warehouse (WH):</label>
        <select id="wh" name="wh" required>
        <option value="|--select --|"></option>
            <option value="WH2">WH2</option>
            <option value="WH3">WH3</option>
            <option value="WH6">WH6</option>
            <option value="WH7">WH7</option>
            <option value="WH9">WH9</option>
            <option value="WH10">WH10</option>
        </select>

        <label for="workshop">Workshop:</label>
        <select id="workshop" name="workshop" required>
        <option value="|--select --|"></option>
            <option value="WS01">WS01</option>
            <option value="WS02">WS02</option>
            <option value="WS03">WS03</option>
            <option value="WS04">WS04</option>
            <option value="WS05">WS05</option>
            <option value="WS06">WS06</option>
            <option value="WS07">WS07</option>
            <option value="PMC">PMC</option>
            <option value="HR & ADMIN">HR & ADMIN</option>
        </select>

        <label for="pc_code">PC Code:</label>
        <input type="text" id="pc_code" name="pc_code" required>

        <label for="asset_code">Asset Code:</label>
        <input type="text" id="asset_code" name="asset_code" required>

        <label for="problem_type">Type of Problem:</label>
        <select id="problem_type" name="problem_type" required>
        <option value="|--select --|"></option>
            <option value="Hardware">Hardware</option>
            <option value="Software">Software</option>
            <option value="Network">Network</option>
            <option value="Printer">Printer</option>
            <option value="Other">Other</option>
        </select>

        <label for="description">Short Description:</label>
        <input type="text" id="description" name="description" required>

        <label for="details">Problem Details:</label>
        <textarea id="details" name="details" rows="4" required></textarea>

        <button type="submit">Submit</button> 

        <style>
    .live-status-btn {
        display: inline-block;
        padding: 10px 20px;
        background-color:rgb(8, 136, 25); /* Blue color */
        color: white;
        text-decoration: none;
        font-size: 16px;
        font-weight: bold;
        border-radius: 5px;
        transition: background-color 0.3s ease;
        width: 90%;
        text-align: center;
        margin-top: 10px;
    }

    .live-status-btn:hover {
        background-color:rgb(117, 184, 255); /* Darker blue on hover */
    }
</style>

<?php
if (isset($_SESSION['aname']) && $_SESSION['aname'] == 'admin') {
?>
    <a href="livestatus.php" class="live-status-btn">Live Status</a>
<?php
}
?>

    </form>
</div>

</body>
</html>
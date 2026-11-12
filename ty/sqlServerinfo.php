<?php
// Define a function to log connection events
function logConnectionEvent($event) {
    $logFile = 'connection.log'; // Specify the path to your log file
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] $event\n";

    // Append the log entry to the log file
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}

$servername["TY"] = "";
$phpUsername["TY"] = "";
$phpPassword["TY"] = "";
$dbname["TY"] = "";

$servername["AT"] = "";
$phpUsername["AT"] = "";
$phpPassword["AT"] = "";
$dbname["AT"] = "";

$servername["CpC"] = "";
$dbname["CpC"] = "";
$phpUsername["CpC"] = "";
$phpPassword["CpC"] = "";

$servernameUserDB = "";
$phpUsernameUserDB = "";
$phpPasswordUserDB = "";
$userDB  = "";

$parts1 = parse_url($_SERVER['REQUEST_URI']);
$query1 = [];
if (isset($parts1['query'])) {
    parse_str($parts1['query'], $query1);
}




$Periods  = [
            [ "period" => "TY",  "periodLong" => "Team Yankee"],
            [ "period" => "AT",  "periodLong" => "Asian Theatre (Custom Lists)"],
            [ "period" => "CpC",  "periodLong" => "Checkpoint Charlie"]
            
        ];

// Create connection
if (!isset($pdo)) {
    try {
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ];
        $pdo = new PDO("mysql:host=$servernameUserDB;dbname=$userDB;charset=utf8mb4", $phpUsernameUserDB, $phpPasswordUserDB, $options);
    } catch(PDOException $e) {
        $pdo = null;
        echo "<!--". "User DB Connection failed: " . $e->getMessage() . "-->";
    }
}



    $dbname1 = $dbname["TY"];
    $servername1 = $servername["TY"];
    $phpUsername1 = $phpUsername["TY"];
    $phpPassword1 = $phpPassword["TY"];




if (($query1['pd']??"") == "AT"||($query['pd']??"") == "AT") {
    
    $dbname1 = $dbname["AT"];
    $servername1 = $servername["AT"];
    $phpUsername1 = $phpUsername["AT"];
    $phpPassword1 = $phpPassword["AT"];

}

if (($query1['pd']??"") == "CpC"||($query['pd']??"") == "CpC") {
    $dbname1 = $dbname["CpC"];
    $servername1 = $servername["CpC"];
    $phpUsername1 = $phpUsername["CpC"];
    $phpPassword1 = $phpPassword["CpC"];
}
unset($query1);
unset($parts1);

if (!isset($conn)) {
    $conn = new mysqli($servername1, $phpUsername1, $phpPassword1, $dbname1);
    $conn->set_charset("utf8mb4");
    $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 30);
}

// Check connection
if ($conn->connect_error) {
    $conn->close();
    $pdo = null;
    die("List Data Connection failed: " . $conn->connect_error);
}


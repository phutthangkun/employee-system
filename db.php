<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydata";

$con = new mysqli($servername, $username, $password, $dbname);
$con->set_charset("utf8mb4");
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydata";

$con = new mysqli($servername, $username, $password, $dbname);
$con->set_charset("utf8mb4");
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>

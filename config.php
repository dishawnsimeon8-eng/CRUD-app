<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Config</title>
</head>
<body>
   <?php
$host = "mysql-1f580c5c-dishawnsimeon8-083c.k.aivencloud.com";
$user = "avnadmin";
$password = "YOUR_AIVEN_PASSWORD";
$database = "defaultdb";
$port = 15584;

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database,
    $port
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "Connected successfully!";
?>
</body>
</html>
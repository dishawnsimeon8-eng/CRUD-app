<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete</title>
</head>
<body>
    <?php
include 'config.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM employee WHERE employee_id=$id");

header("Location:index.php");
?>
</body>
</html>
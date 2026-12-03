<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<body>
    <?php
include 'config.php';

$id = $_GET['id'];

$result = mysqli_query($conn,
          "SELECT * FROM employee WHERE employee_id=$id");

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];

    mysqli_query($conn,
      "UPDATE employee
       SET first_name='$fname',
           last_name='$lname',
           email='$email'
       WHERE employee_id=$id");

    header("Location:index.php");
}
?>

<form method="POST">
    First Name:
    <input type="text" name="fname"
    value="<?php echo $row['first_name']; ?>"><br>

    Last Name:
    <input type="text" name="lname"
    value="<?php echo $row['last_name']; ?>"><br>

    Email:
    <input type="email" name="email"
    value="<?php echo $row['email']; ?>"><br>

    <input type="submit" name="update" value="Update">
</form>
</body>
</html>
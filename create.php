<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
</head>
<body>
    <?php
include 'config.php';

if(isset($_POST['submit']))
{
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];

    $sql = "INSERT INTO employee(first_name,last_name,email)
            VALUES('$fname','$lname','$email')";

    mysqli_query($conn,$sql);

    header("Location:index.php");
}
?>

<form method="POST">
    First Name:
    <input type="text" name="fname"><br>

    Last Name:
    <input type="text" name="lname"><br>

    Email:
    <input type="email" name="email"><br>

    <input type="submit" name="submit" value="Save">
</form>
    
</body>
</html>
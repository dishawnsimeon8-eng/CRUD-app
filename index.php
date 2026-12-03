<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App test</title>
</head>
<body>
<?php
include 'config.php';

$sql = "SELECT * FROM employee";
$result = mysqli_query($conn, $sql);
?>

<h2>Employee List</h2>

<a href="create.php">Add Employee</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?php echo $row['employee_id']; ?></td>
    <td><?php echo $row['first_name']; ?></td>
    <td><?php echo $row['last_name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td>
        <a href="update.php?id=<?php echo $row['employee_id']; ?>">Edit</a>
        <a href="delete.php?id=<?php echo $row['employee_id']; ?>">Delete</a>
    </td>
</tr>
<?php
}
?>
</table>
    
</body>
</html>
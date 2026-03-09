<?php
include "db.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    mysqli_query($conn, "UPDATE students SET 
        name='$name',
        email='$email',
        phone='$phone'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Student</h2>

<form method="POST">
    Name:
    <input type="text" name="name" value="<?php echo $row['name']; ?>"><br>

    Email:
    <input type="text" name="email" value="<?php echo $row['email']; ?>"><br>

    Phone:
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
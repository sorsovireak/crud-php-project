<?php
include "db.php";

if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];

    mysqli_query($conn,"INSERT INTO students(name,email,phone)
                        VALUES('$name','$email','$phone')");

    header("Location:index.php");
}
?>

<form method="POST">
Name: <input type="text" name="name"><br><br>
Email: <input type="text" name="email"><br><br>
Phone: <input type="text" name="phone"><br><br>
<button name="submit">Submit</button>
</form>
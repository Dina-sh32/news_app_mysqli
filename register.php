<?php
include 'db.php';
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $hash = password_hash($pass, PASSWORD_BCRYPT);
    $sql = "INSERT INTO users(name,email,password) VALUES('$name','$email','$hash')";
    if(mysqli_query($conn,$sql)){
        header("Location: login.php");
    } else {
        echo "خطأ: " . mysqli_error($conn);
    }
}
?>
<form method="post">
    <input type="text" name="name" placeholder="الاسم" required><br>
    <input type="email" name="email" placeholder="الايميل" required><br>
    <input type="password" name="password" placeholder="كلمة المرور" required><br>
    <button type="submit" name="register">تسجيل</button>
</form>

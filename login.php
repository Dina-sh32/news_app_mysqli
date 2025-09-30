<?php
include 'db.php';
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($pass,$row['password'])){
            $_SESSION['user_id']=$row['id'];
            $_SESSION['user_name']=$row['name'];
            header("Location: dashboard.php");
        } else {
            echo "كلمة المرور غير صحيحة";
        }
    } else {
        echo "الايميل غير موجود";
    }
}
?>
<form method="post">
    <input type="email" name="email" placeholder="الايميل" required><br>
    <input type="password" name="password" placeholder="كلمة المرور" required><br>
    <button type="submit" name="login">دخول</button>
</form>

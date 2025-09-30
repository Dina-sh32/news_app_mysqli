<?php
include 'db.php';
if(!isset($_SESSION['user_id'])){header("Location: login.php");}
if(isset($_POST['save'])){
    $name = $_POST['name'];
    $sql = "INSERT INTO categories(name) VALUES('$name')";
    mysqli_query($conn,$sql);
    header("Location: view_categories.php");
}
?>
<form method="post">
    <input type="text" name="name" placeholder="اسم الفئة" required><br>
    <button type="submit" name="save">حفظ</button>
</form>

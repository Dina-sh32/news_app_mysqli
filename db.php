<?php
$conn = mysqli_connect("localhost", "root", "", "news_db");
if(!$conn){
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
session_start();
?>

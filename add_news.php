<?php
include 'db.php';
if(!isset($_SESSION['user_id'])){header("Location: login.php");}
if(isset($_POST['save'])){
    $title = $_POST['title'];
    $cat = $_POST['category_id'];
    $details = $_POST['details'];
    $user = $_SESSION['user_id'];
    $img = null;
    if(isset($_FILES['image']) && $_FILES['image']['name']!=''){
        $img = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'],"uploads/".$img);
    }
    $sql = "INSERT INTO news(title,category_id,details,image,user_id) VALUES('$title','$cat','$details','$img','$user')";
    mysqli_query($conn,$sql);
    header("Location: view_news.php");
}
$cats = mysqli_query($conn,"SELECT * FROM categories");
?>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="عنوان الخبر" required><br>
    <select name="category_id">
        <?php while($c=mysqli_fetch_assoc($cats)){ ?>
            <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
        <?php } ?>
    </select><br>
    <textarea name="details" placeholder="تفاصيل الخبر"></textarea><br>
    <input type="file" name="image"><br>
    <button type="submit" name="save">حفظ</button>
</form>

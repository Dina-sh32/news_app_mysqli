<?php
include 'db.php';
$id = $_GET['id'];
$q = mysqli_query($conn,"SELECT * FROM news WHERE id='$id'");
$item = mysqli_fetch_assoc($q);
$cats = mysqli_query($conn,"SELECT * FROM categories");
if(isset($_POST['update'])){
    $title = $_POST['title'];
    $cat = $_POST['category_id'];
    $details = $_POST['details'];
    $img = $item['image'];
    if(isset($_FILES['image']) && $_FILES['image']['name']!=''){
        $img = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'],"uploads/".$img);
    }
    $sql = "UPDATE news SET title='$title',category_id='$cat',details='$details',image='$img' WHERE id='$id'";
    mysqli_query($conn,$sql);
    header("Location: view_news.php");
}
?>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="title" value="<?php echo $item['title']; ?>"><br>
    <select name="category_id">
        <?php while($c=mysqli_fetch_assoc($cats)){ ?>
            <option value="<?php echo $c['id']; ?>" <?php if($c['id']==$item['category_id']) echo 'selected'; ?>><?php echo $c['name']; ?></option>
        <?php } ?>
    </select><br>
    <textarea name="details"><?php echo $item['details']; ?></textarea><br>
    <input type="file" name="image"><br>
    <button type="submit" name="update">تحديث</button>
</form>

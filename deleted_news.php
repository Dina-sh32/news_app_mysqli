<?php
include 'db.php';
$q = "SELECT n.*,c.name as cname,u.name as uname FROM news n
JOIN categories c ON n.category_id=c.id
JOIN users u ON n.user_id=u.id
WHERE n.status='deleted'";
$result = mysqli_query($conn,$q);
echo "<h3>الأخبار المحذوفة</h3><table border='1'><tr><th>ID</th><th>العنوان</th><th>الفئة</th><th>المستخدم</th><th>تفاصيل</th></tr>";
while($row=mysqli_fetch_assoc($result)){
    echo "<tr>
    <td>".$row['id']."</td>
    <td>".$row['title']."</td>
    <td>".$row['cname']."</td>
    <td>".$row['uname']."</td>
    <td>".$row['details']."</td>
    </tr>";
}
echo "</table>";
?>

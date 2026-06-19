<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM posts WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST">
Title:
<input type="text" name="title" value="<?php echo $row['title']; ?>">

<br><br>

Content:
<textarea name="content"><?php echo $row['content']; ?></textarea>

<br><br>

<input type="submit" value="Update">
</form>

<?php

if($_SERVER["REQUEST_METHOD"]=="POST")
{
$title=$_POST['title'];
$content=$_POST['content'];

$conn->query("UPDATE posts SET title='$title', content='$content' WHERE id=$id");

echo "Post Updated Successfully";
}
?>
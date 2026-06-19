<?php

include 'db.php';

$title = $_POST['title'];
$content = $_POST['content'];

$sql = "INSERT INTO posts(title, content)
VALUES('$title','$content')";

if($conn->query($sql))
{
    echo "Post Added Successfully";
}
else
{
    echo "Error";
}

?>
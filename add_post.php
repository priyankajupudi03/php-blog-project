<?php
include 'db.php';

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO posts(title,content)
            VALUES('$title','$content')";

    if($conn->query($sql)){
        echo "Post Added Successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Post</title>
</head>
<body>

<h2>Add New Post</h2>

<form method="POST">
    Title:
    <input type="text" name="title" required><br><br>

    Content:
    <textarea name="content" required></textarea><br><br>

    <input type="submit" name="submit" value="Add Post">
</form>

</body>
</html>
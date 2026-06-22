<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if(!isset($_GET['id'])){
    die("No ID Found");
}

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM posts WHERE id=$id");

if(!$result || $result->num_rows == 0){
    die("Post Not Found");
}

$row = $result->fetch_assoc();

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $content = $_POST['content'];

    $conn->query("UPDATE posts SET title='$title', content='$content' WHERE id=$id");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>

<h2>Edit Post</h2>

<form method="POST">
    Title:
    <input type="text" name="title" value="<?php echo $row['title']; ?>">
    <br><br>

    Content:
    <textarea name="content"><?php echo $row['content']; ?></textarea>
    <br><br>

    <input type="submit" name="update" value="Update Post">
</form>

</body>
</html>
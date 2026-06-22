<?php
include 'db.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

if($search != ""){
    $sql = "SELECT * FROM posts
            WHERE title LIKE '%$search%'
            OR content LIKE '%$search%'
            LIMIT $start, $limit";

    $count_sql = "SELECT COUNT(*) as total FROM posts
                  WHERE title LIKE '%$search%'
                  OR content LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM posts LIMIT $start, $limit";
    $count_sql = "SELECT COUNT(*) as total FROM posts";
}

$result = $conn->query($sql);

$count_result = $conn->query($count_sql);
$count_row = $count_result->fetch_assoc();
$total_pages = ceil($count_row['total'] / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Posts</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h1 class="text-center mb-4">Blog Posts</h1>

    <div class="d-flex justify-content-between mb-3">
        <a href="add_post.php" class="btn btn-success">Add New Post</a>

        <form method="GET" class="d-flex">
            <input type="text" name="search"
                   class="form-control me-2"
                   placeholder="Search Posts"
                   value="<?php echo $search; ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <?php
    while($row = $result->fetch_assoc()){
    ?>
        <div class="card mb-3">
            <div class="card-body">
                <h3><?php echo $row['title']; ?></h3>

                <p><?php echo $row['content']; ?></p>

                <a href="edit_post.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a href="delete_post.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
                    Delete
                </a>
            </div>
        </div>
    <?php
    }
    ?>

    <div class="mt-4">
        <?php
        for($i = 1; $i <= $total_pages; $i++){
            echo "<a class='btn btn-outline-primary me-1' href='?page=".$i."&search=".$search."'>".$i."</a>";
        }
        ?>
    </div>

</div>

</body>
</html>
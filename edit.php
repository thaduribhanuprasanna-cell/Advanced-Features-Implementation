<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch Post
$stmt = mysqli_prepare($conn, "SELECT * FROM posts WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}

$post = mysqli_fetch_assoc($result);

$message = "";

// Update Post
if (isset($_POST['update'])) {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {

        $message = "<div class='alert alert-danger'>All fields are required.</div>";

    } else {

        $update = mysqli_prepare($conn, "UPDATE posts SET title=?, content=? WHERE id=?");
        mysqli_stmt_bind_param($update, "ssi", $title, $content, $id);

        if (mysqli_stmt_execute($update)) {

            header("Location: index.php?msg=updated");
            exit();

        } else {

            $message = "<div class='alert alert-danger'>Failed to update post.</div>";

        }

        mysqli_stmt_close($update);
    }
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Edit Post</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Blog Post</h3>

</div>

<div class="card-body">

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">Title</label>

<input
type="text"
name="title"
class="form-control"
value="<?php echo htmlspecialchars($post['title']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Content</label>

<textarea
name="content"
class="form-control"
rows="8"
required><?php echo htmlspecialchars($post['content']); ?></textarea>

</div>

<button
type="submit"
name="update"
class="btn btn-warning">

Update Post

</button>

<a href="index.php" class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>

<?php
mysqli_close($conn);
?>
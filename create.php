<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['save'])) {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {

        $message = "<div class='alert alert-danger'>All fields are required.</div>";

    } else {

        $stmt = mysqli_prepare($conn, "INSERT INTO posts (title, content) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $title, $content);

        if (mysqli_stmt_execute($stmt)) {

            header("Location: index.php?msg=added");
            exit();

        } else {

            $message = "<div class='alert alert-danger'>Unable to save post.</div>";

        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Create Post</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Create New Blog Post</h3>

</div>

<div class="card-body">

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">Post Title</label>

<input
type="text"
name="title"
class="form-control"
placeholder="Enter post title"
required>

</div>

<div class="mb-3">

<label class="form-label">Post Content</label>

<textarea
name="content"
class="form-control"
rows="8"
placeholder="Write your blog content..."
required></textarea>

</div>

<button
type="submit"
name="save"
class="btn btn-success">

Save Post

</button>

<a href="index.php" class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>
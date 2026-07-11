<?php
session_start();
include "config.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Check whether the post exists
$stmt = mysqli_prepare($conn, "SELECT id FROM posts WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header("Location: index.php");
    exit();
}

mysqli_stmt_close($stmt);

// Delete the post
$delete = mysqli_prepare($conn, "DELETE FROM posts WHERE id = ?");
mysqli_stmt_bind_param($delete, "i", $id);

if (mysqli_stmt_execute($delete)) {

    mysqli_stmt_close($delete);
    mysqli_close($conn);

    header("Location: index.php?msg=deleted");
    exit();

} else {

    mysqli_stmt_close($delete);
    mysqli_close($conn);

    echo "<script>
            alert('Failed to delete post.');
            window.location='index.php';
          </script>";
}
?>
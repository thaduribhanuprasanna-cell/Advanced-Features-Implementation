<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Search
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Pagination
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$start = ($page - 1) * $limit;

// Count Total Records
$countQuery = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM posts WHERE title LIKE ? OR content LIKE ?");
$searchParam = "%$search%";
mysqli_stmt_bind_param($countQuery, "ss", $searchParam, $searchParam);
mysqli_stmt_execute($countQuery);
$countResult = mysqli_stmt_get_result($countQuery);
$totalRow = mysqli_fetch_assoc($countResult);

$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);

// Fetch Posts
$stmt = mysqli_prepare($conn, "SELECT * FROM posts WHERE title LIKE ? OR content LIKE ? ORDER BY id DESC LIMIT ?, ?");
mysqli_stmt_bind_param($stmt, "ssii", $searchParam, $searchParam, $start, $limit);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Blog Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>Blog Dashboard</h2>

<div>

<span class="me-3">
Welcome,
<strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
</span>

<a href="create.php" class="btn btn-success">+ New Post</a>

<a href="logout.php" class="btn btn-danger">Logout</a>

</div>

</div>

<?php
if (isset($_GET['msg'])) {

if ($_GET['msg'] == "added") {
echo "<div class='alert alert-success'>Post Added Successfully.</div>";
}

if ($_GET['msg'] == "updated") {
echo "<div class='alert alert-success'>Post Updated Successfully.</div>";
}

if ($_GET['msg'] == "deleted") {
echo "<div class='alert alert-success'>Post Deleted Successfully.</div>";
}

}
?>

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by title or content..."
value="<?php echo htmlspecialchars($search); ?>">

<button class="btn btn-primary">
Search
</button>

</div>

</form>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Title</th>

<th>Content</th>

<th>Date</th>

<th width="180">Action</th>

</tr>

</thead>

<tbody>

<?php

if (mysqli_num_rows($result) > 0) {

while ($row = mysqli_fetch_assoc($result)) {

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['title']); ?></td>

<td><?php echo htmlspecialchars(substr($row['content'], 0, 100)); ?>...</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a
href="delete.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this post?');">
Delete
</a>

</td>

</tr>

<?php

}

} else {

?>

<tr>

<td colspan="5" class="text-center">
No Posts Found
</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

<nav>

<ul class="pagination justify-content-center">

<?php

for ($i = 1; $i <= $totalPages; $i++) {

?>

<li class="page-item <?php if ($page == $i) echo 'active'; ?>">

<a
class="page-link"
href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">

<?php echo $i; ?>

</a>

</li>

<?php
}
?>

</ul>

</nav>

</div>

</body>

</html>

<?php
mysqli_stmt_close($stmt);
mysqli_stmt_close($countQuery);
mysqli_close($conn);
?>
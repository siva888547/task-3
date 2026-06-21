<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    // Prepared statement (correct & safe)
    $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $content);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Add New Post</h2>

<form method="POST">
    <div class="mb-3">
        <input type="text" name="title" class="form-control" placeholder="Enter title" required>
    </div>

    <div class="mb-3">
        <textarea name="content" class="form-control" placeholder="Enter content" required></textarea>
    </div>

    <button type="submit" name="submit" class="btn btn-success">Save</button>
</form>

</body>
</html>
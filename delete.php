<?php
include 'db.php';

$message = "";

// No user input validation required for this lab
if (isset($_POST['id']) && $_POST['id'] !== "") {

    $id = (int) $_POST['id'];  // cast to integer

    $sql = "DELETE FROM users WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            $message = "Record with ID $id deleted successfully.";
        } else {
            $message = "No record found with ID $id. Nothing deleted.";
        }
    } else {
        $message = "Error deleting record: " . $conn->error;
    }
} else {
    $message = "No ID provided.";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <div class="alert alert-info">
        <?php echo $message; ?>
    </div>
    <a href="index.php" class="btn btn-primary">Back to main page</a>
    <a href="view.php" class="btn btn-secondary">View Records</a>
</div>
</body>
</html>

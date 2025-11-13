<?php
include 'db.php';

// For this “seed data” version we don't really need POST values,
// but it's okay to leave them here.
$email     = $_POST['email']     ?? '';
$address   = $_POST['address']   ?? '';
$city      = $_POST['city']      ?? '';
$province  = $_POST['province']  ?? '';
$area_code = $_POST['area_code'] ?? '';

$sql = "INSERT INTO users (email, address, city, province, area_code) VALUES
('amit.sharma@gmail.com',   '101 Forest Hill',     'Etobicoke',   'ON', '416'),
('lakshay.k@yahoo.com',     '22 Land Dr',          'Mississauga', 'ON', '613'),
('rahul.kumar@hotmail.com', '55 Albion Rd',        'Toronto',     'ON', '905'),
('simran.k@gmail.com',      '90 B Hills',          'Brampton',    'ON', '905'),
('navneet.n@outlook.com',   '107 Ring Road',       'Malton',      'ON', '647')";


if ($conn->query($sql) === TRUE) {
    $message = "Records inserted successfully!";
} else {
    $message = "Error: " . $conn->error;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Insert Result</title>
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
<?php
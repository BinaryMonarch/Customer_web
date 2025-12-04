<?php
include('database.php');

$id = "";
$name = "";
$email = "";
$address = "";
$phone = "";


if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM customers WHERE id=$id";
    $res = $conn->query($sql);
    $row = $res->fetch_assoc();

    $name    = $row['name'];
    $email   = $row['email'];
    $address = $row['address'];
    $phone   = $row['phone'];
}


if (isset($_POST['update'])) {

    $id      = $_POST['id'];
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $address = $_POST['address'];
    $phone   = $_POST['phone'];

    $u = "UPDATE customers SET
          name='$name',
          email='$email',
          address='$address',
          phone='$phone'
          WHERE id=$id";

    $conn->query($u);
    header("Location: list.php");
    exit();
}


$html_id      = htmlspecialchars($id);
$html_name    = htmlspecialchars($name);
$html_email   = htmlspecialchars($email);
$html_address = htmlspecialchars($address);
$html_phone   = htmlspecialchars($phone);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Customer Services</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="add.php">Add</a></li>
                    <li class="nav-item"><a class="nav-link" href="edit.php">Edit</a></li>
                    <li class="nav-item"><a class="nav-link" href="list.php">View</a></li>
                    <li class="nav-item"><a class="nav-link active" href="delete.php">Delete</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card p-4 col-md-6 mx-auto shadow-sm">
            <h3 class="text-center mb-4">Edit Customer</h3>

            <form method="POST" action="edit.php">

                <input type="hidden" name="id" value="<?= $html_id ?>">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?= $html_name ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?= $html_email ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2" required><?= $html_address ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="<?= $html_phone ?>" required>
                </div>

                <button type="submit" name="update" class="btn btn-success w-100">Update Customer</button>
            </form>
        </div>
    </div>

</body>

</html>
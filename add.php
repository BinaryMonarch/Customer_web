<?php
include('database.php');

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone_no = $_POST['phone'];

    $add = "INSERT INTO customers (name,email,address,phone)
    VALUES('$name','$email','$address','$phone_no')";
    if ($conn->query($add) === TRUE) {

        $message = "<div class='alert alert-success'>Customer added successfully.</div>";
    } else {
        $message = "<div class='alert alert-warning'>No customer added.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management</title>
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
        <div class="card shadow-sm p-4 col-md-6 mx-auto">

            <h3 class="text-center mb-4">Add Customer</h3>
            <?php if (!empty($message)) {
                echo $message;
            }
            ?>
            <form method="POST" action="add.php">


                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
                </div>


                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                </div>


                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Enter address"
                        required></textarea>
                </div>


                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" placeholder="Enter phone number" required>
                </div>


                <button type="submit" class="btn btn-primary w-100" name="submit">Add Customer</button>

            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
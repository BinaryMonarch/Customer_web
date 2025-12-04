<?php
include('database.php');

$message = "";
$email = "";
if (isset($_GET['email'])) {
    $email = $_GET['email'];
    if (isset($_POST['delete'])) {



        $sql = "DELETE FROM customers WHERE email='$email'";
        if ($conn->query($sql) === TRUE) {
            if ($conn->affected_rows > 0) {
                $message = "<div class='alert alert-success'>Customer with email <strong>$email</strong> deleted successfully.</div>";
            } else {
                $message = "<div class='alert alert-warning'>No customer found with email <strong>$email</strong>.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Error deleting customer.</div>";
        }
    }
}
$html_email   = htmlspecialchars($email);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Customer by Email</title>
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



    <div class="container mt-5" style="max-width: 500px;">
        <div class="card p-4 mx-auto shadow-sm">
            <h3 class="text-center mb-4">Delete Customer </h3>

            <?php if (!empty($message)) {
                echo $message;
            }
            ?>

            <form method="POST">
                <input type="email" name="email" class="form-control mb-3" placeholder="Enter customer email"
                    value="<?= $html_email ?>" required>
                <button type="submit" name="delete" class="btn btn-danger w-100">Delete</button>
            </form>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
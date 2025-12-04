<?php
include('database.php');


$result = $conn->query("SELECT * FROM customers");
$customers = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Customer Services bhavesh</a>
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
        <div class="card shadow-sm p-4">

            <h3 class="text-center mb-4">Customer List</h3>

            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($customers)) {
                        foreach ($customers as $customer) {
                            echo "<tr>
                <td>{$customer['id']}</td>
                <td>{$customer['name']}</td>
                <td>{$customer['email']}</td>
                <td>{$customer['address']}</td>
                <td>{$customer['phone']}</td>
                <td>
                <a href='edit.php?id={$customer['id']}'  class='btn btn-primary btn-sm'>Edit</a>
                <a href='delete.php?email={$customer['email']}' class='btn btn-danger btn-sm'>Delete</a></td>
              </tr>";
                        }
                    } else {
                        echo "<tr>
            <td colspan='5' class='text-center'>No customers found</td>
          </tr>";
                    }
                    ?>

                </tbody>
            </table>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
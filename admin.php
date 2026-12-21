
<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM registrations ORDER BY registered_at DESC");
$registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Sports Registrations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="text-center mb-4">Sports Registration Admin</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped bg-white">
            <thead class="table-success">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Sport</th>
                    <th>Registered At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registrations as $row) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['age']) ?></td>
                    <td><?= htmlspecialchars($row['gender'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['sport']) ?></td>
                    <td><?= htmlspecialchars($row['registered_at']) ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <p class="text-center">
        Total Registrations: <?= count($registrations) ?>
    </p>

    <div class="text-center">
        <a href="index.html" class="btn btn-success">Back to Registration</a>
    </div>
</div>

</body>
</html>

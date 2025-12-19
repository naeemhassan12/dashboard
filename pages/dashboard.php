<?php
include "config/dashboard_db.php"; // your DB connection
$message = "";


if (isset($_POST['add_data'])) {
    $user = mysqli_real_escape_string($conn, trim($_POST['user']));
    $revenue = mysqli_real_escape_string($conn, trim($_POST['revenue']));
    $report = mysqli_real_escape_string($conn, trim($_POST['report']));

    $sql = "INSERT INTO dashboard_data (user_name, revenue, report) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sds", $user, $revenue, $report);
    if (mysqli_stmt_execute($stmt)) {
        $message = "<div class='alert alert-success'>Data added successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Failed to add data.</div>";
    }
    mysqli_stmt_close($stmt);
}

// 🔹 Update Data
if (isset($_POST['update_data'])) {
    $id = intval($_POST['id']);
    $user = mysqli_real_escape_string($conn, trim($_POST['user']));
    $revenue = mysqli_real_escape_string($conn, trim($_POST['revenue']));
    $report = mysqli_real_escape_string($conn, trim($_POST['report']));

    $sql = "UPDATE dashboard_data SET user_name=?, revenue=?, report=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sdsi", $user, $revenue, $report, $id);
    if (mysqli_stmt_execute($stmt)) {
        $message = "<div class='alert alert-success'>Data updated successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Failed to update data.</div>";
    }
    mysqli_stmt_close($stmt);
}

// 🔹 Delete Data
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM dashboard_data WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: index.php?page=dashboard");
    exit;
}

// 🔹 Fetch all data
$sql = "SELECT * FROM dashboard_data ORDER BY id DESC";
$res = mysqli_query($conn, $sql);
$dataList = mysqli_fetch_all($res, MYSQLI_ASSOC);
?>

<div id="layoutSidenav_content">
    <main class="p-4">
        <h1 class="mt-4 text-center">Dashboard Data</h1>
        <?= $message ?>

        <!-- 🔹 Form -->
        <div class="card shadow-sm mb-4 p-3">
            <form method="POST" class="row g-2">
                <input type="hidden" name="id" id="data_id">
                <div class="col-md-4">
                    <input type="text" name="user" id="user" class="form-control" placeholder="Enter User Name" required>
                </div>
                <div class="col-md-4">
                    <input type="number" name="revenue" id="revenue" class="form-control" placeholder="Enter Revenue Amount" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="report" id="report" class="form-control" placeholder="Enter Report Details" required>
                </div>
                <div class="col-12 d-flex justify-content-end mt-3">
                    <button type="submit" name="add_data" id="addBtn" class="btn btn-primary me-2">Add Data</button>
                    <button type="submit" name="update_data" id="updateBtn" class="btn btn-success d-none">Update Data</button>
                </div>
            </form>
        </div>

        <!-- 🔹 Table -->
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>User</th>
                            <th>Revenue</th>
                            <th>Report</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dataList as $data): ?>
                            <tr>
                                <td><?= htmlspecialchars($data['user_name']) ?></td>
                                <td><?= $data['revenue'] ?></td>
                                <td><?= htmlspecialchars($data['report']) ?></td>
                                <td><?= $data['created_at'] ?></td>
                                <td>
                                    <button class="btn btn-warning btn-sm editBtn"
                                        data-id="<?= $data['id'] ?>"
                                        data-user="<?= htmlspecialchars($data['user_name']) ?>"
                                        data-revenue="<?= $data['revenue'] ?>"
                                        data-report="<?= htmlspecialchars($data['report']) ?>">Edit</button>
                                    <a href="index.php?page=dashboard&delete=<?= $data['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
    // 🔹 Handle Edit button click
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('data_id').value = btn.getAttribute('data-id');
            document.getElementById('user').value = btn.getAttribute('data-user');
            document.getElementById('revenue').value = btn.getAttribute('data-revenue');
            document.getElementById('report').value = btn.getAttribute('data-report');

            document.getElementById('addBtn').classList.add('d-none');
            document.getElementById('updateBtn').classList.remove('d-none');
        });
    });
</script>
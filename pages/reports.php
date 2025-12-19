<?php include 'config/report_db.php'; ?>

<?php
// Handle Add Report
if (isset($_POST['add_report'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $created_at = $_POST['created_at'];

    $stmt = $conn->prepare("INSERT INTO reports (title, description, created_at) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $description, $created_at);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php?page=reports");
    exit;
}

// Handle Update Report
if (isset($_POST['update_report'])) {
    //$id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $created_at = $_POST['created_at'];

    $stmt = $conn->prepare("UPDATE reports SET title=?, description=?, created_at=? WHERE id=?");
    $stmt->bind_param("sssi", $title, $description, $created_at, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: reports.php?page=reports");
    exit;
}

// Handle Delete Report
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM reports WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    //$stmt->close();
    header("Location: reports.php?page=reports");
    exit;
}

// Fetch Edit Data if any
$editData = null;
$editMode = false;
if (isset($_GET['edit'])) {
    $editId = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM reports WHERE id=?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $result = $stmt->get_result();
    $editData = $result->fetch_assoc();
    $editMode = true;
    //$stmt->close();
    header("Location: reports.php?page=reports");
    exit;
}
?>


<title>Reports Management</title>

<div id="layoutSidenav_content">
<div class="container py-4">
    <h1 class="mb-4 text-center">Reports Management</h1>

    <!-- Add/Edit Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="" method="POST" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="title" class="form-control" placeholder="Report Title" required
                        value="<?php echo $editMode ? htmlspecialchars($editData['title']) : ''; ?>">
                </div>
                <div class="col-md-4">
                    <input type="text" name="description" class="form-control" placeholder="Report Description" required
                        value="<?php echo $editMode ? htmlspecialchars($editData['description']) : ''; ?>">
                </div>
                <div class="col-md-3">
                    <input type="datetime-local" name="created_at" class="form-control" required
                        value="<?php 
                            echo $editMode 
                                ? date('Y-m-d\TH:i', strtotime($editData['created_at'])) 
                                : date('Y-m-d\TH:i'); 
                        ?>">
                </div>
                <div class="col-md-2 d-flex">
                    <?php if ($editMode): ?>
                        <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
                        <button type="submit" name="update_report" class="btn btn-success w-100">Update</button>
                        <a href="reports.php" class="btn btn-secondary w-100 ms-1">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add_report" class="btn btn-primary w-100">Add Report</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">All Reports</h5>
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM reports ORDER BY id DESC";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['title']}</td>
                                <td>{$row['description']}</td>
                                <td>{$row['created_at']}</td>
                                <td>
                                    <a href='index.php?edit={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                    <a href='reports.php?delete={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure?')\">Delete</a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No reports found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>


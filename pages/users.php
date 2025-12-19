<?php
include "config/user_db.php"; // DB connection

$message = "";

// Handle Add User
if (isset($_POST['add_user'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $role     = mysqli_real_escape_string($conn, $_POST['role']);

    $sql = "INSERT INTO users (username, email, role) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $role);
    if (mysqli_stmt_execute($stmt)) {
        $message = "<div class='alert alert-success'>User added successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Failed to add user.</div>";
    }
    mysqli_stmt_close($stmt);
}

// Handle Update User
if (isset($_POST['update_user'])) {
    $id       = intval($_POST['id']);
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $role     = mysqli_real_escape_string($conn, $_POST['role']);

    $sql = "UPDATE users SET username=?, email=?, role=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $username, $email, $role, $id);
    if (mysqli_stmt_execute($stmt)) {
        $message = "<div class='alert alert-success'>User updated successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Failed to update user.</div>";
    }
    mysqli_stmt_close($stmt);
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM users WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: index.php?page=users");
    exit;
}

// Fetch all users
$sql = "SELECT * FROM users ORDER BY id DESC";
$res = mysqli_query($conn, $sql);
$users = mysqli_fetch_all($res, MYSQLI_ASSOC);
?>

<div id="layoutSidenav_content">
  <main class="p-4">
    <div class="container">
      <h1 class="mb-4 text-center">User Management</h1>
      <?= $message ?>
      <p class="text-center text-muted mb-4">Add, edit, and manage users easily.</p>

      <!-- User Form -->
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <form method="POST" class="row g-3">
            <input type="hidden" name="id" id="user_id">
            <div class="col-md-4">
              <label for="username" class="form-label">Full Name</label>
              <input type="text" id="username" name="username" class="form-control" placeholder="Enter user name" required>
            </div>
            <div class="col-md-4">
              <label for="email" class="form-label">Email</label>
              <input type="email" id="email" name="email" class="form-control" placeholder="Enter email address" required>
            </div>
            <div class="col-md-4">
              <label for="role" class="form-label">Role</label>
              <select id="role" name="role" class="form-select" required>
                <option value="" selected disabled>Select role</option>
                <option value="Admin">Admin</option>
                <option value="Editor">Editor</option>
                <option value="Viewer">Viewer</option>
              </select>
            </div>
            <div class="col-12 d-flex justify-content-end mt-3">
              <button type="submit" name="add_user" id="addBtn" class="btn btn-primary me-2">Add User</button>
              <button type="submit" name="update_user" id="updateBtn" class="btn btn-success d-none">Update User</button>
            </div>
          </form>
        </div>
      </div>

      <!-- User Table -->
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title mb-3">User List</h5>
          <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $user): ?>
              <tr>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['role']) ?></td>
                <td><?= $user['created_at'] ?></td>
                <td>
                  <button class="btn btn-warning btn-sm editBtn" 
                          data-id="<?= $user['id'] ?>" 
                          data-username="<?= htmlspecialchars($user['username']) ?>"
                          data-email="<?= htmlspecialchars($user['email']) ?>"
                          data-role="<?= $user['role'] ?>">Edit</button>
                  <a href="index.php?page=users&delete=<?= $user['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<script>
  // Handle Edit button click
  document.querySelectorAll('.editBtn').forEach(button => {
    button.addEventListener('click', () => {
      document.getElementById('user_id').value = button.getAttribute('data-id');
      document.getElementById('username').value = button.getAttribute('data-username');
      document.getElementById('email').value = button.getAttribute('data-email');
      document.getElementById('role').value = button.getAttribute('data-role');

      document.getElementById('addBtn').classList.add('d-none');
      document.getElementById('updateBtn').classList.remove('d-none');
    });
  });
</script>

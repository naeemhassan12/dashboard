<?php
include "config/settings_db.php"; // Adjust path to your DB connection

$message = "";

// Ensure settings row exists
$checkSql = "SELECT * FROM settings LIMIT 1";
$checkRes = mysqli_query($conn, $checkSql);

if (!$checkRes) {
    die("<div class='alert alert-danger m-3'>Database error: " . mysqli_error($conn) . "</div>");
}

$settings = mysqli_fetch_assoc($checkRes);

if (!$settings) {
    // Insert default row
    $defaultSite = "My Website";
    $defaultEmail = "info@example.com";
    $defaultPhone = "";
    $defaultAddress = "";

    $insertSql = "INSERT INTO settings (site_name, email, phone, address) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insertSql);
    mysqli_stmt_bind_param($stmt, "ssss", $defaultSite, $defaultEmail, $defaultPhone, $defaultAddress);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $checkRes = mysqli_query($conn, $checkSql);
    $settings = mysqli_fetch_assoc($checkRes);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = isset($_POST['site_name']) ? mysqli_real_escape_string($conn, trim($_POST['site_name'])) : '';
    $email     = isset($_POST['email']) ? mysqli_real_escape_string($conn, trim($_POST['email'])) : '';
    $phone     = isset($_POST['phone']) ? mysqli_real_escape_string($conn, trim($_POST['phone'])) : '';
    $address   = isset($_POST['address']) ? mysqli_real_escape_string($conn, trim($_POST['address'])) : '';

    // Update settings
    $updateSql = "UPDATE settings SET site_name=?, email=?, phone=?, address=?, updated_at=NOW() WHERE id=?";
    $stmt = mysqli_prepare($conn, $updateSql);
    $id = $settings['id'];
    mysqli_stmt_bind_param($stmt, "ssssi", $site_name, $email, $phone, $address, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        $message = "<div class='alert alert-success'>Settings updated successfully.</div>";
        $res = mysqli_query($conn, $checkSql);
        $settings = mysqli_fetch_assoc($res);
    } else {
        $message = "<div class='alert alert-danger'>Failed to update settings.</div>";
    }
}

// Helper function for safe output
function e($val, $fallback = '') {
    if (!isset($val) || $val === null) return $fallback;
    return htmlspecialchars($val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>

<div id="layoutSidenav_content">
    <main class="p-4">
        <div class="container">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">System Settings</h4>
                </div>

                <div class="card-body">
                    <?= $message ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Website Name</label>
                            <input type="text" name="site_name" class="form-control" value="<?= e($settings['site_name']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?= e($settings['email']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?= e($settings['phone']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="3"><?= e($settings['address']) ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-success px-4">Save Settings</button>
                    </form>
                </div>

                <div class="card-footer text-muted text-end">
                    Last updated: <?= e($settings['updated_at'], 'Never') ?>
                </div>
            </div>
        </div>
    </main>
</div>

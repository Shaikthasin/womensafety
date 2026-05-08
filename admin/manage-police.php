<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('admin');
$page_title = 'Manage Police';

// Add police
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_police'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash('police123', PASSWORD_DEFAULT);
    $station_name = $_POST['station_name'];
    
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone_number, password_hash, user_role, address) VALUES (?, ?, ?, ?, 'police', ?)");
    $stmt->execute([$full_name, $email, $phone, $password, $station_name]);
    $success = "Police officer added successfully!";
}

// Get all police
$stmt = $pdo->query("SELECT * FROM users WHERE user_role = 'police' ORDER BY created_at DESC");
$police_officers = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Manage Police Officers</h2>
    
    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>Add Police Officer</h5>
                </div>
                <div class="card-body">
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Police Station</label>
                            <input type="text" name="station_name" class="form-control" required>
                        </div>
                        <button type="submit" name="add_police" class="btn btn-danger w-100">Add Officer</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-7">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5>Police Officers List</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr><th>Name</th><th>Email</th><th>Phone</th><th>Station</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($police_officers as $officer): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($officer['full_name']); ?></td>
                                        <td><?php echo $officer['email']; ?></td>
                                        <td><?php echo $officer['phone_number']; ?></td>
                                        <td><?php echo htmlspecialchars($officer['address'] ?? 'N/A'); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-danger" onclick="deleteUser(<?php echo $officer['id']; ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function deleteUser(id) {
    if(confirm('Delete this police officer?')) {
        window.location.href = 'delete-user.php?id=' + id;
    }
}
</script>

<?php include '../includes/footer.php'; ?>
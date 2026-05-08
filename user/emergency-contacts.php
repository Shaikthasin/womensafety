<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireLogin();
$user_id = getUserId();
$page_title = 'Emergency Contacts';

// Add contact
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_contact'])) {
    $name = $_POST['contact_name'];
    $phone = $_POST['contact_phone'];
    $email = $_POST['contact_email'];
    $relationship = $_POST['relationship'];
    $is_primary = isset($_POST['is_primary']) ? 1 : 0;
    
    if($is_primary) {
        $pdo->prepare("UPDATE emergency_contacts SET is_primary = 0 WHERE user_id = ?")->execute([$user_id]);
    }
    
    $stmt = $pdo->prepare("INSERT INTO emergency_contacts (user_id, contact_name, contact_phone, contact_email, relationship, is_primary) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $name, $phone, $email, $relationship, $is_primary]);
    $success = "Contact added successfully!";
}

// Delete contact
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM emergency_contacts WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['delete'], $user_id]);
    header('Location: emergency-contacts.php');
    exit();
}

// Get contacts
$stmt = $pdo->prepare("SELECT * FROM emergency_contacts WHERE user_id = ? ORDER BY is_primary DESC");
$stmt->execute([$user_id]);
$contacts = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>Add Emergency Contact</h5>
                </div>
                <div class="card-body">
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label>Contact Name</label>
                            <input type="text" name="contact_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Phone Number</label>
                            <input type="tel" name="contact_phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="contact_email" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Relationship</label>
                            <select name="relationship" class="form-control">
                                <option>Parent</option>
                                <option>Spouse</option>
                                <option>Sibling</option>
                                <option>Friend</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>
                                <input type="checkbox" name="is_primary"> Set as Primary Contact
                            </label>
                        </div>
                        <button type="submit" name="add_contact" class="btn btn-danger w-100">Add Contact</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-7">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5>Your Emergency Contacts</h5>
                </div>
                <div class="card-body">
                    <?php if(count($contacts) > 0): ?>
                        <?php foreach($contacts as $contact): ?>
                            <div class="border-bottom mb-3 pb-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6>
                                            <?php echo htmlspecialchars($contact['contact_name']); ?>
                                            <?php if($contact['is_primary']): ?>
                                                <span class="badge bg-danger">Primary</span>
                                            <?php endif; ?>
                                        </h6>
                                        <small>📞 <?php echo $contact['contact_phone']; ?></small><br>
                                        <small>✉️ <?php echo $contact['contact_email']; ?></small><br>
                                        <small>👥 <?php echo $contact['relationship']; ?></small>
                                    </div>
                                    <div>
                                        <a href="?delete=<?php echo $contact['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this contact?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No emergency contacts added yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
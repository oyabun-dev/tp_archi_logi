<?php
// Database Connection
$host = 'localhost';
$dbname = 'user_management';
$username = 'root';
$password = 'root';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {
        $name = htmlspecialchars(strip_tags($_POST['name'] ?? ''));
        $email = htmlspecialchars(strip_tags($_POST['email'] ?? ''));
        $role = htmlspecialchars(strip_tags($_POST['role'] ?? ''));
        $id = htmlspecialchars(strip_tags($_POST['id'] ?? ''));

        if (!empty($name) && !empty($email) && !empty($role)) {
            if ($action === 'create') {
                $stmt = $pdo->prepare("INSERT INTO users (name, email, role) VALUES (?, ?, ?)");
                $stmt->execute([$name, $email, $role]);
            } elseif ($action === 'update' && !empty($id)) {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
                $stmt->execute([$name, $email, $role, $id]);
            }
        }
        
        header("Location: index.php");
        exit;
    } elseif ($action === 'delete') {
        $id = htmlspecialchars(strip_tags($_POST['id'] ?? ''));
        if (!empty($id)) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
        }
        
        header("Location: index.php");
        exit;
    }
}

$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System</title>
    <!-- Google Fonts for Modern Typography -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .delete-form {
            display: inline-block;
            margin: 0;
        }
    </style>
</head>

<body>
    <div class="background-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <div class="container glass-panel">
        <header>
            <h1>User Management</h1>
            <button id="add-user-btn" class="primary-btn" onclick="openModal()">+ Add User</button>
        </header>

        <div class="table-container">
            <table id="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="users-tbody">
                    <?php if (empty($users)): ?>
                        <tr><td colspan="6" style="text-align: center;">No users found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>#<?= htmlspecialchars($user['id']) ?></td>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><span class="role-badge role-<?= strtolower(htmlspecialchars($user['role'])) ?>"><?= htmlspecialchars($user['role']) ?></span></td>
                                <td><?= date('n/j/Y', strtotime($user['created_at'])) ?></td>
                                <td>
                                    <button class="action-btn edit-btn" onclick="editUser(<?= $user['id'] ?>, '<?= addslashes($user['name']) ?>', '<?= addslashes($user['email']) ?>', '<?= addslashes($user['role']) ?>')">Edit</button>
                                    
                                    <form method="POST" action="index.php" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                        <button type="submit" class="action-btn delete-btn">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal for Add/Edit User -->
    <div id="user-modal" class="modal-overlay hidden">
        <div class="modal-content glass-panel">
            <h2 id="modal-title">Add User</h2>
            <form id="user-form" method="POST" action="index.php">
                <input type="hidden" name="action" id="form-action" value="create">
                <input type="hidden" name="id" id="user-id">

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" name="name" id="name" required placeholder="Jane Doe">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" required placeholder="jane@example.com">
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select name="role" id="role" required>
                        <option value="Admin">Admin</option>
                        <option value="Editor">Editor</option>
                        <option value="User" selected>User</option>
                    </select>
                </div>

                <div class="modal-actions">
                    <button type="button" id="cancel-btn" class="secondary-btn" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="primary-btn">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>

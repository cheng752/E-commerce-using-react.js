<?php
require_once "lib/connection.php";
require "lib/libraryCRUD.php";

$crud = new CRUDLibrary();

// Initialize variables
$user_id = $full_name = $email = $phone = $address = $role = $bod = "";
$editing = false;

// Handle Edit Request
if (isset($_GET['edit'])) {
    $user_id = $_GET['edit'];
    $user = $crud->read("users", ["user_id" => $user_id]);
    if ($user) {
        $user = $user[0];
        $full_name = $user['full_name'];
        $email = $user['email'];
        $phone = $user['phone'];
        $address = $user['address'];
        $role = $user['role'];
        $bod = $user['bod'] ?? "";
        $editing = true;
    }
}

// Handle form submission (Insert or Update)
if (isset($_POST['submit'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $role = $_POST['role'];
    $bod = $_POST['bod'];

    if ($editing) {
        // Update user
        $data = [
            "full_name" => $full_name,
            "email" => $email,
            "phone" => $phone,
            "address" => $address,
            "role" => $role,
            "bod" => $bod
        ];
        $crud->update("users", $data, ["user_id" => $user_id]);
    } else {
        // Insert new user
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $data = [
            "full_name" => $full_name,
            "email" => $email,
            "password" => $password,
            "phone" => $phone,
            "address" => $address,
            "role" => $role,
            "bod" => $bod
        ];
        $crud->create("users", $data);
    }
    // header("Location: index.php?p=user"); // Redirect to prevent resubmission
    // exit;
}

// Fetch all users
$users = $crud->read("users");
?>

<div class="container">
<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#userModal" onclick="resetForm()">New</button>

    
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?= $editing ? 'Edit Employee' : 'Create Employee' ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <input type="hidden" name="user_id" value="<?= $user_id ?>">
                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?= $full_name ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?= $email ?>" required>
                        </div>
                        <?php if (!$editing) { ?>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <?php } ?>
                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?= $phone ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control" value="<?= $address ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Birth of Date</label>
                            <input type="date" name="bod" class="form-control" value="<?= $bod ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Role</label>
                            <select name="role" class="form-control" required>
                                <option value="admin" <?= $role == 'admin' ? 'selected' : '' ?>>Admin</option>
                                <option value="user" <?= $role == 'user' ? 'selected' : '' ?>>User</option>
                            </select>
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<table class="table mt-4">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Role</th>
            <th>Birth of Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user) { ?>
            <tr>
                <td><?= htmlspecialchars($user['user_id']) ?></td>
                <td><?= htmlspecialchars($user['full_name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['phone']) ?></td>
                <td><?= htmlspecialchars($user['address']) ?></td>
                <td><?= htmlspecialchars($user['role']) ?></td>
                <td><?= htmlspecialchars($user['bod'] ?? '') ?></td>
                <td>
                    <a href="index.php?p=user&edit=<?= $user['user_id'] ?>" class="btn btn-warning">Edit</a>
                    <button class="btn btn-danger" onclick="confirmDelete(<?= $user['user_id'] ?>)">Delete</button>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<script>
    function resetForm() {
        document.querySelector("form").reset(); // Clear all form inputs
        document.querySelector("input[name='user_id']").value = ""; // Reset hidden input
        document.querySelector("h5.modal-title").textContent = "Create Employee"; // Change title
        document.querySelector("button[type='submit']").textContent = "Submit"; // Change button text
    }

    function confirmDelete(id) {
        if (confirm("Are you sure you want to delete this user?")) {
            window.location.href = "index.php?p=user&delete=" + id;
        }
    }

    // Automatically open the modal if editing
    <?php if ($editing) { ?>
        document.addEventListener("DOMContentLoaded", function () {
            var userModal = new bootstrap.Modal(document.getElementById("userModal"));
            userModal.show();
        });
    <?php } ?>
</script>

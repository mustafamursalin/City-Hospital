<?php
require_once 'models/user.class.php';
require_once 'models/role.class.php';
require_once 'config/auth.php';

checkRole([1]);

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$row = User::readByID($id);

if (!$row) {
    echo "<div class='alert alert-danger'>User not found! <a href='users'>Go Back</a></div>";
    exit;
}

$roles = Role::readAll();
$error = '';
$success = '';

if (isset($_POST['btn-submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];

    // =============================================
    // IMAGE UPLOAD
    // =============================================
    $image_name = null;
    $upload_dir = 'assets/uploads/users/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            if (!empty($row['image']) && file_exists($upload_dir . $row['image'])) {
                unlink($upload_dir . $row['image']);
            }
            $image_name = 'user_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
        }
    }

    // =============================================
    // UPDATE USER
    // =============================================
    $user = new User($id, $name, $email, $password, $role_id, $image_name);
    $res = $user->update();

    if ($res === true) {
        $success = 'User updated successfully!';
        $row = User::readByID($id);

        // =============================================
        // UPDATE SESSION IF THE EDITED USER IS THE CURRENT USER
        // =============================================
        if ($id == $_SESSION['user_id']) {
            $_SESSION['user_name'] = $row['name'];
            if ($image_name) {
                $_SESSION['user_image'] = $image_name;
            }
        }

    } else {
        $error = $res;
    }
}
?>
<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h3 class="mb-0">Edit User</h3>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $success ?>
            <a href="users" class="alert-link">Go to List</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-20">
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-lg-6 col-sm-12">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Full Name</label>
                            <input type="text" name="name" class="form-control h-60 border-border-color" value="<?= htmlspecialchars($row['name']) ?>" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Email Address</label>
                            <input type="email" name="email" class="form-control h-60 border-border-color" value="<?= htmlspecialchars($row['email']) ?>" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Password (Leave blank to keep current)</label>
                            <input type="password" name="password" class="form-control h-60 border-border-color" placeholder="Enter new password (optional)">
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Role</label>
                            <select class="form-control h-60 border-border-color" name="role_id" required>
                                <option value="">Select Role</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role['id'] ?>" <?= ($role['id'] == $row['role_id']) ? 'selected' : '' ?>>
                                        <?= $role['name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Image Block (Edit Page) -->
                    <div class="col-lg-12">
                        <div class="mb-4">
                            <label class="label text-secondary">Add Avatar</label>
                            <div class="d-flex align-items-center">
                                <div class="avatar-upload mw-100">
                                    <div class="mb-2">
                                        <input type="file" id="imageUpload" class="form-control h-60" accept="image/*" style="padding-top: 18px;" name="image">
                                    </div>
                                    <span class="fs-12 mb-4 d-block">Please upload your image with a size of 135 x 135 (JPG, PNG, GIF, WebP)</span>
                                    <div class="avatar-preview rounded-circle border-0">
                                        <div id="imagePreview" class="rounded-circle" 
                                            style="background-image: url('<?= !empty($row['image']) ? 'assets/uploads/users/' . $row['image'] : 'assets/images/nft-11.png' ?>'); 
                                                    background-size: cover; background-position: center;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="d-flex flex-wrap gap-3">
                            <button class="btn btn-primary py-2 px-4 fw-medium fs-16" type="submit" name="btn-submit">
                                <i class="ri-add-line text-white fw-medium"></i> Update User
                            </button>
                            <a href="users" class="btn btn-secondary py-2 px-4 fw-medium fs-16">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
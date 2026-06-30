<?php
require_once 'models/user.class.php';
require_once 'models/role.class.php';
require_once 'config/auth.php';

checkRole([1]);

$roles = Role::readAll();
$error = '';
$success = '';
$preview_image = null; // 👈 Add this at the top

if (isset($_POST['btn-submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];

    // Image upload handler
    $upload_path = 'assets/uploads/users/';
    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    $image_name = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $image_name = 'user_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_path . $image_name);
        }
    }

    // Check if email already exists
    global $db;
    $check = $db->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        $error = 'Email already registered!';
    } else {
        $user = new User(null, $name, $email, $password, $role_id, $image_name);
        $res = $user->register();

        if (is_numeric($res)) {
            $success = 'User created successfully!';
            // 👇 THIS IS WHERE THE PREVIEW IMAGE IS SET
            $preview_image = $image_name;
        } else {
            $error = $res;
        }
    }
}
?>

<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h3 class="mb-0">Add New User</h3>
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
                            <input type="text" name="name" class="form-control h-60 border-border-color" placeholder="Enter full name" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Email Address</label>
                            <input type="email" name="email" class="form-control h-60 border-border-color" placeholder="Enter email" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Password</label>
                            <input type="password" name="password" class="form-control h-60 border-border-color" placeholder="Enter password" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Role</label>
                            <select class="form-control h-60 border-border-color" name="role_id" required>
                                <option value="">Select Role</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role['id'] ?>"><?= $role['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Image Block -->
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
                                            style="background-image: url('<?= !empty($preview_image) ? 'assets/uploads/users/' . $preview_image : 'assets/images/nft-details-4.png' ?>'); 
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
                                <i class="ri-add-line text-white fw-medium"></i> Create User
                            </button>
                            <a href="users" class="btn btn-secondary py-2 px-4 fw-medium fs-16">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
require_once 'models/user.class.php';
require_once 'config/auth.php';

// Only logged-in users can access
if (!User::isLoggedIn()) {
    header('Location: login');
    exit;
}

$user_id = $_SESSION['user_id'];
$user = User::readByID($user_id);
$error = '';
$success = '';
$preview_image = null; // Add this


if (isset($_POST['btn-submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'] ?? '';
    
    $image_name = null;
    $upload_dir = 'assets/uploads/users/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            if (!empty($user['image']) && file_exists($upload_dir . $user['image'])) {
                unlink($upload_dir . $user['image']);
            }
            $image_name = 'user_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
        }
    }
    
    $updated_user = new User($user_id, $name, $email, $password, $user['role_id'], $image_name);
    $res = $updated_user->update();
    
    if ($res === true) {
        $success = 'Profile updated successfully!';
        // Update session name and image
        $_SESSION['user_name'] = $name;
        if ($image_name) {
            $_SESSION['user_image'] = $image_name;
        }
        // ADD THIS LINE
        $preview_image = $image_name;
        $user = User::readByID($user_id);
    } else {
        $error = $res;
    }
}
?>

<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h3 class="mb-0">My Profile</h3>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-20">
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-lg-6 col-sm-12">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Full Name</label>
                            <input type="text" name="name" class="form-control h-60" value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Email Address</label>
                            <input type="email" name="email" class="form-control h-60" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Role</label>
                            <input type="text" class="form-control h-60" value="<?= htmlspecialchars($user['role_name']) ?>" disabled>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">New Password (leave blank to keep current)</label>
                            <input type="password" name="password" class="form-control h-60" placeholder="Enter new password">
                        </div>
                    </div>

                      <!-- Image Block (Profile Page) -->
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
                                            style="background-image: url('<?= !empty($preview_image) ? 'assets/uploads/users/' . $preview_image : (!empty($user['image']) ? 'assets/uploads/users/' . $user['image'] : 'assets/images/user-144.png') ?>'); 
                                                    background-size: cover; background-position: center;">
                                        </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>

                    <div class="col-lg-12">
                        <button class="btn btn-primary py-2 px-4 fw-medium fs-16" type="submit" name="btn-submit">
                            <i class="ri-save-line"></i> Update Profile
                        </button>
                        <a href="dashboard" class="btn btn-secondary py-2 px-4 fw-medium fs-16">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
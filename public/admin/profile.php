<?php
declare(strict_types=1);

/**
 * Edit Profile Page
 */

require_once __DIR__ . '/../../src/controllers/AuthController.php';
require_once __DIR__ . '/../../src/controllers/ProfileController.php';
require_once __DIR__ . '/../../src/helpers/Session.php';

// Require authentication
$auth = new AuthController();
$auth->requireAuth();

$userId = $auth->getCurrentUserId();
$username = $auth->getCurrentUsername();

$profileController = new ProfileController();
$profile = $profileController->getProfile($userId);

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'update';
    
    if ($action === 'update') {
        // Update profile info
        $result = $profileController->updateProfile($userId, [
            'full_name' => $_POST['full_name'] ?? '',
            'bio' => $_POST['bio'] ?? ''
        ]);
        
        if ($result['success']) {
            $success = 'Profile updated successfully!';
            $profile = $profileController->getProfile($userId);
        } else {
            $error = $result['error'];
        }
    } elseif ($action === 'upload_photo') {
        // Upload profile picture
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] !== UPLOAD_ERR_NO_FILE) {
            $result = $profileController->uploadProfilePic($userId, $_FILES['profile_pic']);
            
            if ($result['success']) {
                $success = 'Profile picture updated!';
                $profile = $profileController->getProfile($userId);
            } else {
                $error = $result['error'];
            }
        } else {
            $error = 'Please select an image to upload.';
        }
    } elseif ($action === 'delete_photo') {
        // Delete profile picture
        $result = $profileController->deleteProfilePic($userId);
        
        if ($result['success']) {
            $success = 'Profile picture removed.';
            $profile = $profileController->getProfile($userId);
        } else {
            $error = $result['error'];
        }
    }
}

// Page content
ob_start();
?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2">Edit Profile</h1>
    <p class="text-gray-400">Update your public profile information</p>
</div>

<!-- Messages -->
<?php if ($success): ?>
    <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
        <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>
        <span><?= htmlspecialchars($success) ?></span>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
        <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0"></i>
        <span><?= htmlspecialchars($error) ?></span>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Profile Picture -->
    <div class="lg:col-span-1">
        <div class="bg-dark-800 border border-gray-700 rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Profile Picture</h2>
            
            <div class="text-center">
                <!-- Current Picture -->
                <div class="mb-6">
                    <?php if ($profile && !empty($profile['profile_pic'])): ?>
                        <img src="../assets/uploads/<?= htmlspecialchars($profile['profile_pic']) ?>" 
                             alt="Profile"
                             class="w-32 h-32 rounded-full object-cover mx-auto border-4 border-gray-700">
                    <?php else: ?>
                        <div class="w-32 h-32 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center mx-auto border-4 border-gray-700">
                            <span class="text-4xl font-bold text-white">
                                <?= strtoupper(substr($profile['full_name'] ?? 'U', 0, 1)) ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Upload Form -->
                <form method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="action" value="upload_photo">
                    
                    <label class="block">
                        <span class="sr-only">Choose photo</span>
                        <input type="file" 
                               name="profile_pic" 
                               accept="image/jpeg,image/png,image/gif,image/webp"
                               class="block w-full text-sm text-gray-400
                                      file:mr-4 file:py-2 file:px-4
                                      file:rounded-lg file:border-0
                                      file:text-sm file:font-medium
                                      file:bg-primary-500/20 file:text-primary-400
                                      hover:file:bg-primary-500/30
                                      file:cursor-pointer cursor-pointer">
                    </label>
                    
                    <button type="submit"
                            class="w-full py-2 px-4 bg-primary-600 hover:bg-primary-500 text-white font-medium rounded-lg transition-colors flex items-center justify-center gap-2">
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        Upload Photo
                    </button>
                </form>
                
                <?php if ($profile && !empty($profile['profile_pic'])): ?>
                    <form method="POST" class="mt-3">
                        <input type="hidden" name="action" value="delete_photo">
                        <button type="submit"
                                onclick="return confirm('Remove profile picture?')"
                                class="w-full py-2 px-4 bg-red-500/20 hover:bg-red-500/30 text-red-400 font-medium rounded-lg transition-colors flex items-center justify-center gap-2">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                            Remove Photo
                        </button>
                    </form>
                <?php endif; ?>
                
                <p class="text-gray-500 text-xs mt-4">
                    JPG, PNG, GIF or WEBP. Max 2MB.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Profile Information -->
    <div class="lg:col-span-2">
        <div class="bg-dark-800 border border-gray-700 rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Profile Information</h2>
            
            <form method="POST" class="space-y-6">
                <input type="hidden" name="action" value="update">
                
                <!-- Username (Read-only) -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500">@</span>
                        </div>
                        <input type="text" 
                               value="<?= htmlspecialchars($username) ?>"
                               disabled
                               class="w-full pl-10 pr-4 py-3 bg-gray-700/30 border border-gray-600 rounded-xl text-gray-400 cursor-not-allowed">
                    </div>
                    <p class="text-gray-500 text-xs mt-1">Username cannot be changed</p>
                </div>
                
                <!-- Full Name -->
                <div>
                    <label for="full_name" class="block text-sm font-medium text-gray-300 mb-2">
                        Full Name <span class="text-red-400">*</span>
                    </label>
                    <input type="text" 
                           id="full_name" 
                           name="full_name" 
                           value="<?= htmlspecialchars($profile['full_name'] ?? '') ?>"
                           required
                           maxlength="100"
                           class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                           placeholder="Enter your full name">
                </div>
                
                <!-- Bio -->
                <div>
                    <label for="bio" class="block text-sm font-medium text-gray-300 mb-2">Bio</label>
                    <textarea id="bio" 
                              name="bio" 
                              rows="4"
                              maxlength="500"
                              class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all resize-none"
                              placeholder="Tell visitors about yourself..."><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
                    <p class="text-gray-500 text-xs mt-1">
                        <span id="bio-count"><?= strlen($profile['bio'] ?? '') ?></span>/500 characters
                    </p>
                </div>
                
                <!-- Submit -->
                <div class="flex justify-end">
                    <button type="submit"
                            class="py-3 px-6 bg-primary-600 hover:bg-primary-500 text-white font-semibold rounded-xl transition-colors flex items-center gap-2">
                        <i data-lucide="save" class="w-5 h-5"></i>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Character counter for bio
const bioInput = document.getElementById('bio');
const bioCount = document.getElementById('bio-count');

bioInput.addEventListener('input', () => {
    bioCount.textContent = bioInput.value.length;
});
</script>

<?php
$content = ob_get_clean();
$pageTitle = 'Edit Profile';

include __DIR__ . '/../../templates/layouts/admin.php';

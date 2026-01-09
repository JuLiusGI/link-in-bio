<?php
declare(strict_types=1);

/**
 * Admin Dashboard
 */

require_once __DIR__ . '/../../src/controllers/AuthController.php';
require_once __DIR__ . '/../../src/controllers/ProfileController.php';
require_once __DIR__ . '/../../src/controllers/LinkController.php';

// Require authentication
$auth = new AuthController();
$auth->requireAuth();

$userId = $auth->getCurrentUserId();
$username = $auth->getCurrentUsername();

// Get profile and links for stats
$profileController = new ProfileController();
$linkController = new LinkController();

$profile = $profileController->getProfile($userId);
$links = $profile ? $linkController->getLinks((int)$profile['id'], true) : [];

$activeLinks = array_filter($links, fn($l) => $l['is_active']);
$hasProfilePic = !empty($profile['profile_pic']);

// Page content
ob_start();
?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2">Dashboard</h1>
    <p class="text-gray-400">Welcome back, <?= htmlspecialchars($profile['full_name'] ?? $username) ?>!</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Links -->
    <div class="bg-dark-800 border border-gray-700 rounded-2xl p-6 hover:border-primary-500/50 transition-colors">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-primary-500/20 rounded-xl flex items-center justify-center">
                <i data-lucide="link-2" class="w-6 h-6 text-primary-400"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-white"><?= count($links) ?></p>
                <p class="text-gray-400 text-sm">Total Links</p>
            </div>
        </div>
    </div>
    
    <!-- Active Links -->
    <div class="bg-dark-800 border border-gray-700 rounded-2xl p-6 hover:border-green-500/50 transition-colors">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center">
                <i data-lucide="check-circle" class="w-6 h-6 text-green-400"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-white"><?= count($activeLinks) ?></p>
                <p class="text-gray-400 text-sm">Active Links</p>
            </div>
        </div>
    </div>
    
    <!-- Profile Status -->
    <div class="bg-dark-800 border border-gray-700 rounded-2xl p-6 hover:border-purple-500/50 transition-colors">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center">
                <i data-lucide="user-check" class="w-6 h-6 text-purple-400"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-white"><?= $hasProfilePic ? '100%' : '75%' ?></p>
                <p class="text-gray-400 text-sm">Profile Complete</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-dark-800 border border-gray-700 rounded-2xl p-6 mb-8">
    <h2 class="text-lg font-semibold text-white mb-4">Quick Actions</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="profile.php" 
           class="flex flex-col items-center gap-3 p-4 bg-gray-700/30 hover:bg-gray-700/50 rounded-xl transition-colors group">
            <div class="w-10 h-10 bg-primary-500/20 rounded-lg flex items-center justify-center group-hover:bg-primary-500/30 transition-colors">
                <i data-lucide="user-circle" class="w-5 h-5 text-primary-400"></i>
            </div>
            <span class="text-sm text-gray-300">Edit Profile</span>
        </a>
        
        <a href="links.php" 
           class="flex flex-col items-center gap-3 p-4 bg-gray-700/30 hover:bg-gray-700/50 rounded-xl transition-colors group">
            <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center group-hover:bg-green-500/30 transition-colors">
                <i data-lucide="plus-circle" class="w-5 h-5 text-green-400"></i>
            </div>
            <span class="text-sm text-gray-300">Add Link</span>
        </a>
        
        <a href="../?u=<?= htmlspecialchars($username) ?>" 
           target="_blank"
           class="flex flex-col items-center gap-3 p-4 bg-gray-700/30 hover:bg-gray-700/50 rounded-xl transition-colors group">
            <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center group-hover:bg-purple-500/30 transition-colors">
                <i data-lucide="external-link" class="w-5 h-5 text-purple-400"></i>
            </div>
            <span class="text-sm text-gray-300">View Profile</span>
        </a>
        
        <button onclick="copyProfileLink()" 
                class="flex flex-col items-center gap-3 p-4 bg-gray-700/30 hover:bg-gray-700/50 rounded-xl transition-colors group">
            <div class="w-10 h-10 bg-orange-500/20 rounded-lg flex items-center justify-center group-hover:bg-orange-500/30 transition-colors">
                <i data-lucide="copy" class="w-5 h-5 text-orange-400"></i>
            </div>
            <span class="text-sm text-gray-300">Copy Link</span>
        </button>
    </div>
</div>

<!-- Your Public Link -->
<div class="bg-gradient-to-r from-primary-600/20 to-purple-600/20 border border-primary-500/30 rounded-2xl p-6">
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h3 class="text-lg font-semibold text-white mb-1">Your Public Link</h3>
            <p class="text-gray-400 text-sm" id="profile-link">
                <?= htmlspecialchars((isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname(dirname($_SERVER['PHP_SELF'])) . '/?u=' . $username) ?>
            </p>
        </div>
        <button onclick="copyProfileLink()" 
                class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
            <i data-lucide="copy" class="w-4 h-4"></i>
            Copy
        </button>
    </div>
</div>

<script>
function copyProfileLink() {
    const link = document.getElementById('profile-link').textContent;
    navigator.clipboard.writeText(link).then(() => {
        alert('Link copied to clipboard!');
    });
}
</script>

<?php
$content = ob_get_clean();
$pageTitle = 'Dashboard';

include __DIR__ . '/../../templates/layouts/admin.php';

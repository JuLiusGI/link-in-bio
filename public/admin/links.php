<?php
declare(strict_types=1);

/**
 * Manage Links Page
 */

require_once __DIR__ . '/../../src/controllers/AuthController.php';
require_once __DIR__ . '/../../src/controllers/ProfileController.php';
require_once __DIR__ . '/../../src/controllers/LinkController.php';

// Require authentication
$auth = new AuthController();
$auth->requireAuth();

$userId = $auth->getCurrentUserId();
$username = $auth->getCurrentUsername();

$profileController = new ProfileController();
$linkController = new LinkController();

$profile = $profileController->getProfile($userId);
$profileId = $profile ? (int)$profile['id'] : 0;

$success = '';
$error = '';

// Check if profile exists
if (!$profile) {
    $error = 'Profile not found. Please set up your profile first.';
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'add':
            $result = $linkController->addLink($profileId, [
                'label' => $_POST['label'] ?? '',
                'url' => $_POST['url'] ?? ''
            ]);
            if ($result['success']) {
                $success = 'Link added successfully!';
            } else {
                $error = $result['error'];
            }
            break;
            
        case 'update':
            $linkId = (int)($_POST['link_id'] ?? 0);
            $result = $linkController->updateLink($linkId, $profileId, [
                'label' => $_POST['label'] ?? '',
                'url' => $_POST['url'] ?? ''
            ]);
            if ($result['success']) {
                $success = 'Link updated successfully!';
            } else {
                $error = $result['error'];
            }
            break;
            
        case 'delete':
            $linkId = (int)($_POST['link_id'] ?? 0);
            $result = $linkController->deleteLink($linkId, $profileId);
            if ($result['success']) {
                $success = 'Link deleted.';
            } else {
                $error = $result['error'];
            }
            break;
            
        case 'move_up':
            $linkId = (int)($_POST['link_id'] ?? 0);
            $linkController->moveUp($linkId, $profileId);
            break;
            
        case 'move_down':
            $linkId = (int)($_POST['link_id'] ?? 0);
            $linkController->moveDown($linkId, $profileId);
            break;
            
        case 'toggle':
            $linkId = (int)($_POST['link_id'] ?? 0);
            $linkController->toggleActive($linkId, $profileId);
            break;
    }
}

// Get updated links
$links = $linkController->getLinks($profileId, true);

// Page content
ob_start();
?>

<!-- Page Header -->
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-white mb-2">Manage Links</h1>
        <p class="text-gray-400">Add, edit, and organize your social links</p>
    </div>
    <button onclick="openAddModal()" 
            class="py-2 px-4 bg-primary-600 hover:bg-primary-500 text-white font-medium rounded-xl transition-colors flex items-center gap-2">
        <i data-lucide="plus" class="w-5 h-5"></i>
        Add Link
    </button>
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

<!-- Links List -->
<div class="bg-dark-800 border border-gray-700 rounded-2xl overflow-hidden">
    <?php if (empty($links)): ?>
        <div class="p-12 text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-gray-700/50 rounded-full flex items-center justify-center">
                <i data-lucide="link-2-off" class="w-8 h-8 text-gray-500"></i>
            </div>
            <h3 class="text-lg font-medium text-white mb-2">No links yet</h3>
            <p class="text-gray-400 mb-4">Add your first social link to get started</p>
            <button onclick="openAddModal()" 
                    class="py-2 px-4 bg-primary-600 hover:bg-primary-500 text-white font-medium rounded-lg transition-colors inline-flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Add Your First Link
            </button>
        </div>
    <?php else: ?>
        <div class="divide-y divide-gray-700">
            <?php foreach ($links as $index => $link): ?>
                <div class="p-4 flex items-center gap-4 hover:bg-gray-700/30 transition-colors <?= !$link['is_active'] ? 'opacity-50' : '' ?>">
                    <!-- Reorder Buttons -->
                    <div class="flex flex-col gap-1">
                        <?php if ($index > 0): ?>
                            <form method="POST" class="inline">
                                <input type="hidden" name="action" value="move_up">
                                <input type="hidden" name="link_id" value="<?= $link['id'] ?>">
                                <button type="submit" class="p-1 text-gray-400 hover:text-white transition-colors">
                                    <i data-lucide="chevron-up" class="w-4 h-4"></i>
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="p-1 text-gray-600"><i data-lucide="chevron-up" class="w-4 h-4"></i></span>
                        <?php endif; ?>
                        
                        <?php if ($index < count($links) - 1): ?>
                            <form method="POST" class="inline">
                                <input type="hidden" name="action" value="move_down">
                                <input type="hidden" name="link_id" value="<?= $link['id'] ?>">
                                <button type="submit" class="p-1 text-gray-400 hover:text-white transition-colors">
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="p-1 text-gray-600"><i data-lucide="chevron-down" class="w-4 h-4"></i></span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Link Icon -->
                    <div class="w-10 h-10 bg-primary-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i data-lucide="link" class="w-5 h-5 text-primary-400"></i>
                    </div>
                    
                    <!-- Link Info -->
                    <div class="flex-1 min-w-0">
                        <h3 class="font-medium text-white truncate"><?= htmlspecialchars($link['label']) ?></h3>
                        <p class="text-sm text-gray-400 truncate"><?= htmlspecialchars($link['url']) ?></p>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        <!-- Toggle Active -->
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="link_id" value="<?= $link['id'] ?>">
                            <button type="submit" 
                                    class="p-2 rounded-lg transition-colors <?= $link['is_active'] ? 'text-green-400 hover:bg-green-500/20' : 'text-gray-500 hover:bg-gray-700' ?>"
                                    title="<?= $link['is_active'] ? 'Disable' : 'Enable' ?>">
                                <i data-lucide="<?= $link['is_active'] ? 'eye' : 'eye-off' ?>" class="w-5 h-5"></i>
                            </button>
                        </form>
                        
                        <!-- Edit -->
                        <button onclick="openEditModal(<?= htmlspecialchars(json_encode($link)) ?>)"
                                class="p-2 text-gray-400 hover:text-white hover:bg-gray-700 rounded-lg transition-colors"
                                title="Edit">
                            <i data-lucide="pencil" class="w-5 h-5"></i>
                        </button>
                        
                        <!-- Delete -->
                        <form method="POST" class="inline" onsubmit="return confirm('Delete this link?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="link_id" value="<?= $link['id'] ?>">
                            <button type="submit" 
                                    class="p-2 text-red-400 hover:text-red-300 hover:bg-red-500/20 rounded-lg transition-colors"
                                    title="Delete">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Add/Edit Modal -->
<div id="linkModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-dark-800 border border-gray-700 rounded-2xl p-6 w-full max-w-md mx-4">
        <div class="flex items-center justify-between mb-6">
            <h2 id="modalTitle" class="text-xl font-bold text-white">Add Link</h2>
            <button onclick="closeModal()" class="text-gray-400 hover:text-white transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        
        <form method="POST" id="linkForm">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="link_id" id="formLinkId" value="">
            
            <div class="space-y-4">
                <div>
                    <label for="label" class="block text-sm font-medium text-gray-300 mb-2">
                        Label <span class="text-red-400">*</span>
                    </label>
                    <input type="text" 
                           id="label" 
                           name="label" 
                           required
                           maxlength="100"
                           class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                           placeholder="e.g., GitHub, LinkedIn, Portfolio">
                </div>
                
                <div>
                    <label for="url" class="block text-sm font-medium text-gray-300 mb-2">
                        URL <span class="text-red-400">*</span>
                    </label>
                    <input type="url" 
                           id="url" 
                           name="url" 
                           required
                           class="w-full px-4 py-3 bg-gray-700/50 border border-gray-600 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                           placeholder="https://example.com">
                </div>
            </div>
            
            <div class="flex gap-3 mt-6">
                <button type="button" 
                        onclick="closeModal()"
                        class="flex-1 py-3 px-4 bg-gray-700 hover:bg-gray-600 text-white font-medium rounded-xl transition-colors">
                    Cancel
                </button>
                <button type="submit"
                        class="flex-1 py-3 px-4 bg-primary-600 hover:bg-primary-500 text-white font-semibold rounded-xl transition-colors">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const modal = document.getElementById('linkModal');
const modalTitle = document.getElementById('modalTitle');
const formAction = document.getElementById('formAction');
const formLinkId = document.getElementById('formLinkId');
const labelInput = document.getElementById('label');
const urlInput = document.getElementById('url');

function openAddModal() {
    modalTitle.textContent = 'Add Link';
    formAction.value = 'add';
    formLinkId.value = '';
    labelInput.value = '';
    urlInput.value = '';
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    labelInput.focus();
}

function openEditModal(link) {
    modalTitle.textContent = 'Edit Link';
    formAction.value = 'update';
    formLinkId.value = link.id;
    labelInput.value = link.label;
    urlInput.value = link.url;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    labelInput.focus();
}

function closeModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Close on backdrop click
modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
});

// Close on Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
});
</script>

<?php
$content = ob_get_clean();
$pageTitle = 'Manage Links';

include __DIR__ . '/../../templates/layouts/admin.php';

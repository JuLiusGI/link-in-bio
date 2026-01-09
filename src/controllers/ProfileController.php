<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Profile.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../helpers/FileUpload.php';

/**
 * Profile Controller
 * 
 * Handles profile management operations.
 */

class ProfileController
{
    private Profile $profileModel;
    private string $uploadDir;

    public function __construct()
    {
        $this->profileModel = new Profile();
        $this->uploadDir = dirname(__DIR__, 2) . '/public/assets/uploads/';
    }

    /**
     * Get profile by user ID
     */
    public function getProfile(int $userId): ?array
    {
        return $this->profileModel->findByUserId($userId);
    }

    /**
     * Update profile information
     */
    public function updateProfile(int $userId, array $data): array
    {
        // Validate input
        $validator = new Validator($data);
        $validator
            ->required('full_name', 'Full Name')
            ->maxLength('full_name', 100, 'Full Name')
            ->maxLength('bio', 500, 'Bio');

        if ($validator->fails()) {
            return [
                'success' => false,
                'error' => $validator->firstError()
            ];
        }

        // Sanitize
        $sanitizedData = [
            'full_name' => Validator::sanitize($data['full_name']),
            'bio' => isset($data['bio']) ? Validator::sanitize($data['bio']) : ''
        ];

        // Update
        $success = $this->profileModel->update($userId, $sanitizedData);

        return [
            'success' => $success,
            'error' => $success ? null : 'Failed to update profile.'
        ];
    }

    /**
     * Upload profile picture
     */
    public function uploadProfilePic(int $userId, array $file): array
    {
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            return [
                'success' => false,
                'error' => 'No file uploaded.'
            ];
        }

        $uploader = new FileUpload($this->uploadDir);
        $filename = $uploader->upload($file);

        if ($filename === false) {
            return [
                'success' => false,
                'error' => $uploader->firstError()
            ];
        }

        // Delete old profile pic if exists
        $oldPic = $this->profileModel->getProfilePic($userId);
        if ($oldPic) {
            $uploader->delete($oldPic);
        }

        // Update database
        $success = $this->profileModel->updateProfilePic($userId, $filename);

        if (!$success) {
            // Rollback: delete the new upload
            $uploader->delete($filename);
            return [
                'success' => false,
                'error' => 'Failed to update profile picture.'
            ];
        }

        return [
            'success' => true,
            'filename' => $filename
        ];
    }

    /**
     * Delete profile picture
     */
    public function deleteProfilePic(int $userId): array
    {
        $uploader = new FileUpload($this->uploadDir);
        
        // Get current pic
        $currentPic = $this->profileModel->getProfilePic($userId);
        
        if ($currentPic) {
            $uploader->delete($currentPic);
        }

        // Update database
        $success = $this->profileModel->deleteProfilePic($userId);

        return [
            'success' => $success,
            'error' => $success ? null : 'Failed to remove profile picture.'
        ];
    }

    /**
     * Get public profile by username
     */
    public function getPublicProfile(string $username): ?array
    {
        return $this->profileModel->findByUsername($username);
    }
}

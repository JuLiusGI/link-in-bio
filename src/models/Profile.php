<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/**
 * Profile Model
 * 
 * Handles profile CRUD operations.
 */

class Profile
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find profile by user ID
     */
    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM profiles WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Find profile by username (joins with users table)
     */
    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, u.username 
             FROM profiles p 
             JOIN users u ON u.id = p.user_id 
             WHERE u.username = ?"
        );
        $stmt->execute([$username]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Create a new profile
     */
    public function create(int $userId, string $fullName, string $bio = ''): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO profiles (user_id, full_name, bio) VALUES (?, ?, ?)"
        );
        $stmt->execute([$userId, $fullName, $bio]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update profile information
     */
    public function update(int $userId, array $data): bool
    {
        $fields = [];
        $values = [];

        if (isset($data['full_name'])) {
            $fields[] = 'full_name = ?';
            $values[] = $data['full_name'];
        }

        if (isset($data['bio'])) {
            $fields[] = 'bio = ?';
            $values[] = $data['bio'];
        }

        if (isset($data['profile_pic'])) {
            $fields[] = 'profile_pic = ?';
            $values[] = $data['profile_pic'];
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $userId;
        $sql = "UPDATE profiles SET " . implode(', ', $fields) . " WHERE user_id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    /**
     * Update profile picture
     */
    public function updateProfilePic(int $userId, string $filename): bool
    {
        $stmt = $this->db->prepare("UPDATE profiles SET profile_pic = ? WHERE user_id = ?");
        return $stmt->execute([$filename, $userId]);
    }

    /**
     * Get current profile picture filename
     */
    public function getProfilePic(int $userId): ?string
    {
        $stmt = $this->db->prepare("SELECT profile_pic FROM profiles WHERE user_id = ?");
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result['profile_pic'] ?? null;
    }

    /**
     * Delete profile picture (set to null)
     */
    public function deleteProfilePic(int $userId): bool
    {
        $stmt = $this->db->prepare("UPDATE profiles SET profile_pic = NULL WHERE user_id = ?");
        return $stmt->execute([$userId]);
    }
}

<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/**
 * Link Model
 * 
 * Handles social link CRUD operations.
 */

class Link
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find link by ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM links WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Get all links for a profile (ordered)
     */
    public function getByProfileId(int $profileId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM links 
             WHERE profile_id = ? AND is_active = 1 
             ORDER BY sort_order ASC"
        );
        $stmt->execute([$profileId]);
        return $stmt->fetchAll();
    }

    /**
     * Get all links (including inactive) for admin
     */
    public function getAllByProfileId(int $profileId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM links 
             WHERE profile_id = ? 
             ORDER BY sort_order ASC"
        );
        $stmt->execute([$profileId]);
        return $stmt->fetchAll();
    }

    /**
     * Create a new link
     */
    public function create(int $profileId, string $label, string $url): int
    {
        // Get the next sort order
        $nextOrder = $this->getNextSortOrder($profileId);

        $stmt = $this->db->prepare(
            "INSERT INTO links (profile_id, label, url, sort_order) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$profileId, $label, $url, $nextOrder]);
        
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update a link
     */
    public function update(int $id, array $data): bool
    {
        $fields = [];
        $values = [];

        if (isset($data['label'])) {
            $fields[] = 'label = ?';
            $values[] = $data['label'];
        }

        if (isset($data['url'])) {
            $fields[] = 'url = ?';
            $values[] = $data['url'];
        }

        if (isset($data['sort_order'])) {
            $fields[] = 'sort_order = ?';
            $values[] = $data['sort_order'];
        }

        if (isset($data['is_active'])) {
            $fields[] = 'is_active = ?';
            $values[] = $data['is_active'];
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;
        $sql = "UPDATE links SET " . implode(', ', $fields) . " WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    /**
     * Delete a link
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM links WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Toggle link active status
     */
    public function toggleActive(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE links SET is_active = NOT is_active WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }

    /**
     * Update sort order for multiple links
     */
    public function updateOrder(array $linkIds): bool
    {
        $this->db->beginTransaction();
        
        try {
            $stmt = $this->db->prepare("UPDATE links SET sort_order = ? WHERE id = ?");
            
            foreach ($linkIds as $order => $id) {
                $stmt->execute([$order, $id]);
            }
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Move link up in order
     */
    public function moveUp(int $id, int $profileId): bool
    {
        $link = $this->findById($id);
        if (!$link || $link['sort_order'] <= 0) {
            return false;
        }

        $currentOrder = $link['sort_order'];
        
        // Find the link above
        $stmt = $this->db->prepare(
            "SELECT id FROM links 
             WHERE profile_id = ? AND sort_order < ? 
             ORDER BY sort_order DESC LIMIT 1"
        );
        $stmt->execute([$profileId, $currentOrder]);
        $above = $stmt->fetch();

        if ($above) {
            // Swap orders
            $this->db->beginTransaction();
            try {
                $stmtUpdate = $this->db->prepare("UPDATE links SET sort_order = ? WHERE id = ?");
                $stmtUpdate->execute([$currentOrder, $above['id']]);
                $stmtUpdate->execute([$currentOrder - 1, $id]);
                $this->db->commit();
                return true;
            } catch (Exception $e) {
                $this->db->rollBack();
                return false;
            }
        }

        return false;
    }

    /**
     * Move link down in order
     */
    public function moveDown(int $id, int $profileId): bool
    {
        $link = $this->findById($id);
        if (!$link) {
            return false;
        }

        $currentOrder = $link['sort_order'];
        
        // Find the link below
        $stmt = $this->db->prepare(
            "SELECT id FROM links 
             WHERE profile_id = ? AND sort_order > ? 
             ORDER BY sort_order ASC LIMIT 1"
        );
        $stmt->execute([$profileId, $currentOrder]);
        $below = $stmt->fetch();

        if ($below) {
            // Swap orders
            $this->db->beginTransaction();
            try {
                $stmtUpdate = $this->db->prepare("UPDATE links SET sort_order = ? WHERE id = ?");
                $stmtUpdate->execute([$currentOrder, $below['id']]);
                $stmtUpdate->execute([$currentOrder + 1, $id]);
                $this->db->commit();
                return true;
            } catch (Exception $e) {
                $this->db->rollBack();
                return false;
            }
        }

        return false;
    }

    /**
     * Get the next sort order value
     */
    private function getNextSortOrder(int $profileId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(MAX(sort_order), -1) + 1 as next_order FROM links WHERE profile_id = ?"
        );
        $stmt->execute([$profileId]);
        $result = $stmt->fetch();
        return (int) $result['next_order'];
    }

    /**
     * Check if link belongs to profile
     */
    public function belongsToProfile(int $linkId, int $profileId): bool
    {
        $stmt = $this->db->prepare("SELECT 1 FROM links WHERE id = ? AND profile_id = ?");
        $stmt->execute([$linkId, $profileId]);
        return (bool) $stmt->fetch();
    }
}

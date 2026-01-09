<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Link.php';
require_once __DIR__ . '/../helpers/Validator.php';

/**
 * Link Controller
 * 
 * Handles social link management operations.
 */

class LinkController
{
    private Link $linkModel;

    public function __construct()
    {
        $this->linkModel = new Link();
    }

    /**
     * Get all links for a profile
     */
    public function getLinks(int $profileId, bool $includeInactive = false): array
    {
        if ($includeInactive) {
            return $this->linkModel->getAllByProfileId($profileId);
        }
        return $this->linkModel->getByProfileId($profileId);
    }

    /**
     * Add a new link
     */
    public function addLink(int $profileId, array $data): array
    {
        // Validate input
        $validator = new Validator($data);
        $validator
            ->required('label', 'Label')
            ->maxLength('label', 100, 'Label')
            ->required('url', 'URL')
            ->url('url');

        if ($validator->fails()) {
            return [
                'success' => false,
                'error' => $validator->firstError()
            ];
        }

        // Create link
        $linkId = $this->linkModel->create(
            $profileId,
            Validator::sanitize($data['label']),
            $data['url']
        );

        return [
            'success' => $linkId > 0,
            'link_id' => $linkId,
            'error' => $linkId > 0 ? null : 'Failed to add link.'
        ];
    }

    /**
     * Update an existing link
     */
    public function updateLink(int $linkId, int $profileId, array $data): array
    {
        // Verify ownership
        if (!$this->linkModel->belongsToProfile($linkId, $profileId)) {
            return [
                'success' => false,
                'error' => 'Link not found.'
            ];
        }

        // Validate input
        $validator = new Validator($data);
        
        if (isset($data['label'])) {
            $validator->required('label', 'Label')->maxLength('label', 100, 'Label');
        }
        
        if (isset($data['url'])) {
            $validator->required('url', 'URL')->url('url');
        }

        if ($validator->fails()) {
            return [
                'success' => false,
                'error' => $validator->firstError()
            ];
        }

        // Prepare update data
        $updateData = [];
        if (isset($data['label'])) {
            $updateData['label'] = Validator::sanitize($data['label']);
        }
        if (isset($data['url'])) {
            $updateData['url'] = $data['url'];
        }

        $success = $this->linkModel->update($linkId, $updateData);

        return [
            'success' => $success,
            'error' => $success ? null : 'Failed to update link.'
        ];
    }

    /**
     * Delete a link
     */
    public function deleteLink(int $linkId, int $profileId): array
    {
        // Verify ownership
        if (!$this->linkModel->belongsToProfile($linkId, $profileId)) {
            return [
                'success' => false,
                'error' => 'Link not found.'
            ];
        }

        $success = $this->linkModel->delete($linkId);

        return [
            'success' => $success,
            'error' => $success ? null : 'Failed to delete link.'
        ];
    }

    /**
     * Move link up in order
     */
    public function moveUp(int $linkId, int $profileId): array
    {
        if (!$this->linkModel->belongsToProfile($linkId, $profileId)) {
            return ['success' => false, 'error' => 'Link not found.'];
        }

        $success = $this->linkModel->moveUp($linkId, $profileId);
        return ['success' => $success];
    }

    /**
     * Move link down in order
     */
    public function moveDown(int $linkId, int $profileId): array
    {
        if (!$this->linkModel->belongsToProfile($linkId, $profileId)) {
            return ['success' => false, 'error' => 'Link not found.'];
        }

        $success = $this->linkModel->moveDown($linkId, $profileId);
        return ['success' => $success];
    }

    /**
     * Toggle link visibility
     */
    public function toggleActive(int $linkId, int $profileId): array
    {
        if (!$this->linkModel->belongsToProfile($linkId, $profileId)) {
            return ['success' => false, 'error' => 'Link not found.'];
        }

        $success = $this->linkModel->toggleActive($linkId);
        return ['success' => $success];
    }

    /**
     * Update link order (bulk)
     */
    public function updateOrder(array $linkIds, int $profileId): array
    {
        // Verify all links belong to the profile
        foreach ($linkIds as $linkId) {
            if (!$this->linkModel->belongsToProfile((int)$linkId, $profileId)) {
                return ['success' => false, 'error' => 'Invalid link in order list.'];
            }
        }

        $success = $this->linkModel->updateOrder($linkIds);
        return ['success' => $success];
    }
}

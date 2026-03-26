<?php

namespace App\Service;

use Doctrine\DBAL\Connection;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class ActivityLogger
{
    public function __construct(
        private Connection $connection,
        private TokenStorageInterface $tokenStorage,
    ) {}

    public function log(string $action, string $targetData, ?object $user = null): void
    {
        $actor = $user;

        if ($actor === null) {
            $token = $this->tokenStorage->getToken();
            $actor = $token?->getUser();
        }

        $userId   = null;
        $username = 'system';
        $role     = 'NONE';

        if ($actor && is_object($actor)) {
            $userId   = method_exists($actor, 'getId') ? $actor->getId() : null;
            $username = method_exists($actor, 'getUserIdentifier') ? $actor->getUserIdentifier() : (string) $actor;
            $roles    = method_exists($actor, 'getRoles') ? $actor->getRoles() : [];
            $role     = 'ROLE_USER';
            foreach (['ROLE_ADMIN', 'ROLE_STAFF', 'ROLE_USER'] as $r) {
                if (in_array($r, $roles, true)) { $role = $r; break; }
            }
        }

        $this->connection->insert('activity_log', [
            'user_id'     => $userId,
            'username'    => $username,
            'role'        => $role,
            'action'      => strtoupper($action),
            'target_data' => $targetData,
            'created_at'  => (new \DateTime())->format('Y-m-d H:i:s'),
        ]);
    }
}

<?php

namespace App\User\Infrastructure\Persistence\Doctrine;

use App\Shared\Domain\ValueObject\User\UserId;
use App\Shared\Infrastructure\Doctrine\Repository\AbstractRepository;
use App\User\Domain\Entity\User;
use App\User\Domain\Exception\NotFoundException;
use App\User\Domain\Exception\RepositoryException;
use App\User\Domain\Repository\UserRepositoryInterface;
use Doctrine\DBAL\Exception;
use JsonException;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

class UserRepository extends AbstractRepository implements PasswordUpgraderInterface, UserRepositoryInterface
{
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }
        $user->setPassword($newHashedPassword);
        $this->create($user);
    }

    public function create(User $user): int
    {
        return $this->store($user);
    }

    public function find(int $id): ?User
    {
        return $this->entityManager->getRepository(User::class)->find($id);
    }

    public function findByUuid(UserId $uuid): ?User
    {
        return $this->entityManager->getRepository(User::class)->findOneBy([
            'uuid' => $uuid,
        ]);
    }

    public function existsByEmail(string $email): bool
    {
        return null !== $this->entityManager
                ->getRepository(User::class)
                ->findOneBy(['email' => $email]);
    }

    /**
     * @return list<string>
     */
    public function getUserRoleData(UserId $uuid): array
    {
        $tools = [];
        try {
            $result = $this->entityManager->getConnection()->fetchAssociative(
                <<<'SQL'
                    SELECT
                        u.id AS user_id,
                        COALESCE(json_agg(DISTINCT tool.value) FILTER (WHERE tool.value IS NOT NULL), '[]'::json) AS tools,
                        COALESCE(MAX(r.daily_budget_usd), 0) AS daily_budget_usd
                    FROM "user" u
                    LEFT JOIN user_role ur ON ur.user_id = u.id
                    LEFT JOIN role r ON r.id = ur.role_id
                    LEFT JOIN LATERAL json_array_elements_text(r.tools) AS tool(value) ON TRUE
                    WHERE u.uuid = :uuid
                    GROUP BY u.id
                SQL,
                ['uuid' => $uuid->value()],
            );

            if ($result !== false) {
                $tools = json_decode($result['tools'], true, 512, JSON_THROW_ON_ERROR);
            }

        } catch (Exception|JsonException $exception) {
            throw new RepositoryException(
                'Failed to retrieve allowed tool names.',
                previous: $exception,
            );
        }

        if ($result === false) {
            throw new NotFoundException();
        }

        return [
            'user_id' => (int)$result['user_id'],
            'tools' => $tools,
            'daily_budget_usd' => (float)$result['daily_budget_usd'],
        ];
    }
}

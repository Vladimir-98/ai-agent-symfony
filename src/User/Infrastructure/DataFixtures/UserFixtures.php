<?php

declare(strict_types=1);

namespace App\User\Infrastructure\DataFixtures;

use App\User\Domain\Entity\Role;
use App\User\Domain\Entity\User;
use App\User\Domain\Enum\RoleEnum;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Тестовые пользователи для проверки лимитов расхода и доступа к тулам.
 *
 * php bin/console doctrine:fixtures:load --append --group=users
 */
final class UserFixtures extends Fixture implements FixtureGroupInterface
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    )
    {
    }

    public static function getGroups(): array
    {
        return ['users'];
    }

    public function load(ObjectManager $manager): void
    {
        $managerRole = $this->createRole(
            code: RoleEnum::ROLE_MANAGER,
            name: 'Менеджер',
            tools: ['search_properties', 'get_property', 'draft_order', 'search_knowledge_base'],
            dailyBudgetUsd: 0.002,
        );

        $adminRole = $this->createRole(
            code: RoleEnum::ROLE_ADMIN,
            name: 'Администратор',
            tools: ['search_properties', 'get_property', 'draft_order', 'get_current_time', 'search_knowledge_base'],
            dailyBudgetUsd: 200,
        );

        $manager->persist($managerRole);
        $manager->persist($adminRole);

        $manager->persist($this->createUser('manager@example.com', 'Иванов Менеджер', $managerRole));
        $manager->persist($this->createUser('admin@admin.com', 'Петров Админ', $adminRole));

        $manager->flush();
    }

    /**
     * @param list<string> $tools
     */
    private function createRole(
        RoleEnum $code,
        string $name,
        array $tools,
        ?float $dailyBudgetUsd,
    ): Role
    {
        $role = new Role();
        $role->setCode($code);
        $role->setName($name);
        $role->setTools($tools);
        $role->setDailyBudgetUsd($dailyBudgetUsd);

        return $role;
    }

    private function createUser(string $email, string $name, Role $role): User
    {
        $user = new User();
        $user->setEmail($email);
        $user->setName($name);
        $user->addRole($role);
        $user->setPassword($this->passwordHasher->hashPassword($user, '123'));

        return $user;
    }
}

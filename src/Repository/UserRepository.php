<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\User;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Security\User\UserLoaderInterface;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface, UserLoaderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * For throttling mechanism usernames: "Word\0a", "Word\0b", "Word\0c" are different. But the database driver cuts
     * anything after NUL character, which is "\0", so "Word\0a", "Word\0b", "Word\0c" each would query the database
     * as "Word". This allows to bypass throttling safe mechanism of currently 5 tries before limit is reached.
     */
    public function loadUserByIdentifier(string $identifier): ?User
    {
        if (str_contains($identifier, "\0")) {
            return null;
        }

        return $this->findOneBy(['username' => $identifier]);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $user->setUpdatedAt(new DateTimeImmutable());
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    /**
     * PostgreSQL compares text case-sensitively, so without LOWER "Word" and "word" would be two different users
     */
    public function isUsernameTaken(string $username): bool
    {
        $usersCount = $this->createQueryBuilder('u')
            ->select('COUNT(u.id)')
            ->where('LOWER(u.username) = LOWER(:username)')
            ->setParameter('username', $username)
            ->getQuery()
            ->getSingleScalarResult();

        return $usersCount > 0;
    }

    public function isEmailTaken(string $email): bool
    {
        $usersCount = $this->createQueryBuilder('u')
            ->select('COUNT(u.id)')
            ->where('LOWER(u.email) = LOWER(:email)')
            ->setParameter('email', $email)
            ->getQuery()
            ->getSingleScalarResult();

        return $usersCount > 0;
    }
}

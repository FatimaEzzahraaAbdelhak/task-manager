<?php

namespace App\Repository;

use App\Entity\Task;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


class TaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    public function save(Task $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Task $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }


    public function findByFilters(?string $status, ?string $priority)
    {
        $qb = $this->createQueryBuilder('t')
            ->orderBy('t.createdAt', 'DESC');

        if ($status !== null && $status !== '') {
            $isCompleted = $status === 'completed';
            $qb->andWhere('t.isCompleted = :isCompleted')
                ->setParameter('isCompleted', $isCompleted);
        }

        if ($priority !== null && $priority !== '') {
            $qb->andWhere('t.priority = :priority')
                ->setParameter('priority', $priority);
        }

        return $qb->getQuery()->getResult();
    }
}

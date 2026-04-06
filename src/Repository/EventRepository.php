<?php

namespace App\Repository;

use App\Entity\Event;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Event>
 */
class EventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    public function findByFilters(string $search = '', ?string $type = null, bool $isUpcoming = true, ?array $tagIds = null, int $page = 1, int $limit = 10): Paginator
    {
        $qb = $this->createQueryBuilder('e')
            ->distinct()
            ->leftJoin('e.tags', 't')
            ->addSelect('t');

        if ($isUpcoming) {
            $qb->andWhere('e.dateEvent >= :now');
        } else {
            $qb->andWhere('e.dateEvent < :now');
        }

        $qb->setParameter('now', new \DateTime());

        if (!empty($search)) {
            $qb->andWhere('e.name LIKE :search OR t.name LIKE :search')
                ->setParameter('search', '%'.$search.'%');
        }

        if ($type) {
            $qb->andWhere('e.typeEvent = :type')
                ->setParameter('type', $type);
        }

        if (!empty($tagIds)) {
            $qb->andWhere('t.id IN (:tags)')
                ->setParameter('tags', $tagIds);
        }

        $qb->orderBy('e.dateEvent', $isUpcoming ? 'ASC' : 'DESC');

        $qb->setFirstResult(($page - 1) * $limit)->setMaxResults($limit);

        return new Paginator($qb);
    }

    public function findUpcoming(int $limit = 5): array
    {
        return $this->createQueryBuilder('e')
            ->where('e.dateEvent > :now')
            ->setParameter('now', new \DateTime())
            ->orderBy('e.dateEvent', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function countUpcoming(): int
    {
        return $this->createQueryBuilder('e')
            ->select('COUNT(e.id)')
            ->where('e.dateEvent > :now')
            ->setParameter('now', new \DateTime())
            ->getQuery()
            ->getSingleScalarResult();
    }
}

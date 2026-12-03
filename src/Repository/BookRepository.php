<?php

namespace App\Repository;

use App\Dto\BookQuery;
use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    public function findBooksFromCriterias(int $limit, int $offset, array $criterias = []): array
    {

        $qb = $this->createQueryBuilder('b')
            ->orderBy('b.title', \SortDirection::Ascending)
            ->setMaxResults($limit)
            ->setFirstResult($offset);

        if (!empty($criterias['year'])) {
            $qb->andWhere('b.publishedYear >= :year')
                ->setParameter('year', $criterias['year'])
                ->orderBy('b.publishedYear', \SortDirection::Descending);
        }

        if (!empty($criterias['title'])) {
            $qb->andWhere('b.title like :title')
                ->setParameter('title', '%'.$criterias['title'].'%')
                ->addOrderBy('b.title', \SortDirection::Ascending);
        }

        return $qb->getQuery()->getResult();
    }

    public function findBooksFromDto(int $limit, int $offset, BookQuery $bookQuery): array
    {
        $qb = $this->createQueryBuilder('b')
            ->orderBy('b.title', \SortDirection::Ascending)
            ->setMaxResults($limit)
            ->setFirstResult($offset);

        if ($bookQuery->year) {
            $qb->andWhere('b.publishedYear >= :year')
                ->setParameter('year', $bookQuery->year)
                ->orderBy('b.publishedYear', \SortDirection::Descending);
        }

        if ($bookQuery->title) {
            $qb->andWhere('b.title like :title')
                ->setParameter('title', '%'.$bookQuery->title.'%')
                ->addOrderBy('b.title', \SortDirection::Ascending);
        }

        if ($bookQuery->startYear && $bookQuery->endYear) {
            $orModule = $qb->expr()
                ->andX()
                ->add($qb->expr()->gte('b.publishedYear', ':startYear'))
                ->add($qb->expr()->lte('b.publishedYear', ':endYear'));

            $qb->orWhere($orModule)
                ->setParameter('startYear', $bookQuery->startYear)
                ->setParameter('endYear', $bookQuery->endYear);
        }

        if ($bookQuery->isbn) {
            $qb->andWhere('b.isbn like :isbn')
                ->setParameter('isbn', '%'.$bookQuery->isbn.'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function findCustomAggegate(): array
    {
        return $this->createQueryBuilder('b')
            ->select('b.publishedYear')
            ->distinct()
            ->groupBy('b.published')
            ->having('b.publishedYear = :year')
            ->setParameter('year', 1985)
            ->getQuery()->getResult();
    }

    public function findCustomDql() {
        return $this->getEntityManager()->createQuery(
            'SELECT b FROM App\Entity\Book b WHERE b.publishedYear = :publishedYear'
        )->setParameter('publishedYear', 1985)->getResult();
    }

    public function findCustomRawSql(): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $rawSQl = <<<SQL
SELECT * FROM book b WHERE b.isbn like :isbn
SQL;
        $stmt = $conn->prepare($rawSQl);
        $stmt->bindValue('isbn', '%0421%');

        return $stmt->executeQuery()->fetchAssociative();

    }


//    /**
//     * @return Book[] Returns an array of Book objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('b.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Book
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}

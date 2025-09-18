<?php
// src/Repository/BookRepository.php

namespace App\Repository;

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

    /**
     * Obtiene todos los libros con su calificación promedio
     * 
     * @return array
     */
    public function findAllWithAverageRating(): array
    {
        return $this->createQueryBuilder('b')
            ->select('b.id', 'b.title', 'b.author', 'b.published_year', 
                     'AVG(r.rating) as average_rating')
            ->leftJoin('b.reviews', 'r')
            ->groupBy('b.id')
            ->getQuery()
            ->getResult();
    }
}
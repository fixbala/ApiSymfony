<?php
// src/DataFixtures/AppFixtures.php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Review;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Crear libros
        $books = [
            ['title' => 'El Arte de Programar', 'author' => 'Donald Knuth', 'year' => 1968],
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'year' => 2008],
            ['title' => 'Refactoring', 'author' => 'Martin Fowler', 'year' => 1999],
        ];
        
        $bookEntities = [];
        foreach ($books as $bookData) {
            $book = new Book();
            $book->setTitle($bookData['title']);
            $book->setAuthor($bookData['author']);
            $book->setPublishedYear($bookData['year']);
            
            $manager->persist($book);
            $bookEntities[] = $book;
        }
        
        // Crear reseñas
        $reviews = [
            // Reseñas para "El Arte de Programar"
            ['book_index' => 0, 'rating' => 5, 'comment' => 'Obra maestra de la programación. Imprescindible para todo desarrollador serio.'],
            ['book_index' => 0, 'rating' => 4, 'comment' => 'Excelente referencia, aunque un poco densa para leer de cover to cover.'],
            ['book_index' => 0, 'rating' => 5, 'comment' => 'La biblia de los algoritmos. Todo programador debería tener esta serie.'],
            
            // Reseñas para "Clean Code"
            ['book_index' => 1, 'rating' => 5, 'comment' => 'Cambió por completo mi forma de escribir código. Altamente recomendado.'],
            ['book_index' => 1, 'rating' => 4, 'comment' => 'Buenísimo para aprender mejores prácticas de desarrollo.'],
            ['book_index' => 1, 'rating' => 3, 'comment' => 'Buen contenido pero algunos ejemplos podrían ser más claros.'],
            
            // Reseñas para "Refactoring"
            ['book_index' => 2, 'rating' => 5, 'comment' => 'Guía esencial para mejorar código legacy. Mejoró mi productividad enormemente.'],
            ['book_index' => 2, 'rating' => 4, 'comment' => 'Muy práctico con ejemplos concretos de cómo refactorizar código.'],
            ['book_index' => 2, 'rating' => 5, 'comment' => 'Debe estar en la estantería de todo desarrollador que se precie.'],
        ];
        
        foreach ($reviews as $reviewData) {
            $review = new Review();
            $review->setBook($bookEntities[$reviewData['book_index']]);
            $review->setRating($reviewData['rating']);
            $review->setComment($reviewData['comment']);
            
            $manager->persist($review);
        }
        
        $manager->flush();
    }
}
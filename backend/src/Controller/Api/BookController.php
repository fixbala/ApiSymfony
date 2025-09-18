<?php
// src/Controller/Api/BookController.php

namespace App\Controller\Api;

use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api')]
class BookController extends AbstractController
{
    #[Route('/books', name: 'api_books', methods: ['GET'])]
    public function getBooks(BookRepository $bookRepository): JsonResponse
    {
        $books = $bookRepository->findAllWithAverageRating();
        
        // Formatear la respuesta
        $formattedBooks = array_map(function($book) {
            return [
                'title' => $book['title'],
                'author' => $book['author'],
                'published_year' => (int) $book['published_year'],
                'average_rating' => $book['average_rating'] !== null ? 
                    round((float) $book['average_rating'], 2) : null
            ];
        }, $books);
        
        return $this->json($formattedBooks);
    }
}
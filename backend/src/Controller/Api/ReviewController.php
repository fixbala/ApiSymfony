<?php
// src/Controller/Api/ReviewController.php

namespace App\Controller\Api;

use App\Entity\Book;
use App\Entity\Review;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api')]
class ReviewController extends AbstractController
{
    #[Route('/reviews', name: 'api_reviews_create', methods: ['POST'])]
    public function createReview(
        Request $request,
        EntityManagerInterface $entityManager,
        BookRepository $bookRepository,
        ValidatorInterface $validator
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        
        // Validar datos básicos
        if (!$data) {
            return $this->json([
                'error' => 'Datos JSON inválidos'
            ], 400);
        }
        
        // Buscar el libro
        $book = $bookRepository->find($data['book_id'] ?? 0);
        if (!$book) {
            return $this->json([
                'error' => 'Libro no encontrado'
            ], 400);
        }
        
        // Crear la reseña
        $review = new Review();
        $review->setBook($book);
        $review->setRating($data['rating'] ?? 0);
        $review->setComment($data['comment'] ?? '');
        
        // Validar la entidad
        $errors = $validator->validate($review);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[$error->getPropertyPath()] = $error->getMessage();
            }
            
            return $this->json([
                'error' => 'Datos de validación incorrectos',
                'details' => $errorMessages
            ], 400);
        }
        
        // Persistir la reseña
        $entityManager->persist($review);
        $entityManager->flush();
        
        // Respuesta exitosa
        return $this->json([
            'id' => $review->getId(),
            'book_id' => $book->getId(),
            'rating' => $review->getRating(),
            'comment' => $review->getComment(),
            'created_at' => $review->getCreatedAt()->format('Y-m-d H:i:s')
        ], 201);
    }
}
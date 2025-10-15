<?php

namespace App\Controller;

use App\Entity\Book;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

#[Route('/book')]
class BookController extends AbstractController
{
    #[Route('', name: 'list_books', methods: ['GET'])]
    #[OA\Get(
        path: '/book',
        summary: 'Liste tous les livres',
        tags: ['Books']
    )]
    #[OA\Response(
        response: 200,
        description: 'Liste des livres',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(
                properties: [
                    new OA\Property(property: 'id', type: 'integer', example: 1),
                    new OA\Property(property: 'title', type: 'string', example: 'Le Petit Prince'),
                    new OA\Property(property: 'description', type: 'string', example: 'Un conte philosophique'),
                    new OA\Property(property: 'author', type: 'string', example: 'Antoine de Saint-Exupéry'),
                    new OA\Property(property: 'publishedAt', type: 'string', format: 'date-time', example: '1943-04-06 00:00:00'),
                    new OA\Property(property: 'category', type: 'string', example: 'Fiction')
                ]
            )
        )
    )]
    public function listBooks(EntityManagerInterface $entityManager, Request $request): JsonResponse
    {
        $repository = $entityManager->getRepository(Book::class);
        $books = $repository->findAll();

        $booksArray = [];
        foreach ($books as $book) {
            $booksArray[] = [
                'id' => $book->getId(),
                'title' => $book->getTitle(),
                'description' => $book->getDescription(),
                'author' => $book->getAuthor(),
                'publishedAt' => $book->getPublishedAt()->format('Y-m-d H:i:s'),
                'category' => $book->getCategory()
            ];
        }

        return $this->json($booksArray);
    }

    #[Route('/{id}', name: 'get_book', methods: ['GET'])]
    #[OA\Get(
        path: '/book/{id}',
        summary: 'Récupère un livre spécifique par son ID',
        tags: ['Books']
    )]
    #[OA\Parameter(
        name: 'id',
        description: 'ID du livre à récupérer',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer', example: 1)
    )]
    #[OA\Response(
        response: 200,
        description: 'Détails du livre',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'id', type: 'integer', example: 1),
                new OA\Property(property: 'title', type: 'string', example: 'Le Petit Prince'),
                new OA\Property(property: 'description', type: 'string', example: 'Un conte philosophique'),
                new OA\Property(property: 'author', type: 'string', example: 'Antoine de Saint-Exupéry'),
                new OA\Property(property: 'publishedAt', type: 'string', format: 'date-time', example: '1943-04-06 00:00:00'),
                new OA\Property(property: 'category', type: 'string', example: 'Fiction')
            ]
        )
    )]
    #[OA\Response(
        response: 404,
        description: 'Livre non trouvé',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'error', type: 'string', example: 'Book not found')
            ]
        )
    )]
    public function getBook(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $book = $entityManager->getRepository(Book::class)->find($id);

        if (!$book) {
            return $this->json(['error' => 'Book not found'], Response::HTTP_NOT_FOUND);
        }

        return $this->json([
            'id' => $book->getId(),
            'title' => $book->getTitle(),
            'description' => $book->getDescription(),
            'author' => $book->getAuthor(),
            'publishedAt' => $book->getPublishedAt()->format('Y-m-d H:i:s'),
            'category' => $book->getCategory()
        ]);
    }
}

<?php

namespace App\Controller;

use App\Entity\Book;
use App\Entity\Booking;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

#[Route('/booking')]
class BookingController extends AbstractController
{
    #[Route('', name: 'list_bookings', methods: ['GET'])]
    #[OA\Get(
        path: '/booking',
        summary: 'Liste toutes les réservations avec recherche optionnelle par titre',
        tags: ['Bookings']
    )]
    #[OA\Parameter(
        name: 'title',
        description: 'Titre du livre pour filtrer les réservations (recherche partielle)',
        in: 'query',
        required: false,
        schema: new OA\Schema(type: 'string', example: 'Petit Prince')
    )]
    #[OA\Response(
        response: 200,
        description: 'Liste des réservations',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(
                properties: [
                    new OA\Property(property: 'id', type: 'integer', example: 1),
                    new OA\Property(
                        property: 'book',
                        properties: [
                            new OA\Property(property: 'id', type: 'integer', example: 1),
                            new OA\Property(property: 'title', type: 'string', example: 'Le Petit Prince'),
                            new OA\Property(property: 'author', type: 'string', example: 'Antoine de Saint-Exupéry')
                        ],
                        type: 'object'
                    ),
                    new OA\Property(
                        property: 'user',
                        properties: [
                            new OA\Property(property: 'id', type: 'integer', example: 1),
                            new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                            new OA\Property(property: 'email', type: 'string', example: 'john@example.com')
                        ],
                        type: 'object'
                    ),
                    new OA\Property(property: 'startDate', type: 'string', format: 'date-time', example: '2023-12-01 10:00:00'),
                    new OA\Property(property: 'endDate', type: 'string', format: 'date-time', example: '2023-12-15 10:00:00'),
                    new OA\Property(property: 'status', type: 'string', example: 'active')
                ]
            )
        )
    )]
    public function listBookings(EntityManagerInterface $entityManager, Request $request): JsonResponse
    {
        $repository = $entityManager->getRepository(Booking::class);
        
        $bookTitle = $request->query->get('title');
        
        if ($bookTitle) {
            $queryBuilder = $repository->createQueryBuilder('b')
                ->join('b.book', 'book')
                ->where('book.title LIKE :title')
                ->setParameter('title', '%' . $bookTitle . '%');
            
            $bookings = $queryBuilder->getQuery()->getResult();
        } else {
            $bookings = $repository->findAll();
        }

        $bookingsArray = [];
        foreach ($bookings as $booking) {
            $bookingsArray[] = [
                'id' => $booking->getId(),
                'book' => [
                    'id' => $booking->getBook()->getId(),
                    'title' => $booking->getBook()->getTitle(),
                    'author' => $booking->getBook()->getAuthor()
                ],
                'user' => [
                    'id' => $booking->getUser()->getId(),
                    'name' => $booking->getUser()->getName(),
                    'email' => $booking->getUser()->getEmail()
                ],
                'startDate' => $booking->getStartDate()->format('Y-m-d H:i:s'),
                'endDate' => $booking->getEndDate()->format('Y-m-d H:i:s'),
                'status' => $booking->getStatus()
            ];
        }

        return $this->json($bookingsArray);
    }

    #[Route('', name: 'create_booking', methods: ['POST'])]
    #[OA\Post(
        path: '/booking',
        summary: 'Crée une nouvelle réservation',
        tags: ['Bookings']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['bookId', 'userId', 'startDate', 'endDate', 'status'],
            properties: [
                new OA\Property(property: 'bookId', type: 'integer', example: 1),
                new OA\Property(property: 'userId', type: 'integer', example: 1),
                new OA\Property(property: 'startDate', type: 'string', format: 'date-time', example: '2023-12-01 10:00:00'),
                new OA\Property(property: 'endDate', type: 'string', format: 'date-time', example: '2023-12-15 10:00:00'),
                new OA\Property(property: 'status', type: 'string', example: 'active')
            ]
        )
    )]
    #[OA\Response(
        response: 201,
        description: 'Réservation créée avec succès',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Booking created successfully'),
                new OA\Property(
                    property: 'booking',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(
                            property: 'book',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'title', type: 'string', example: 'Le Petit Prince')
                            ],
                            type: 'object'
                        ),
                        new OA\Property(
                            property: 'user',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'name', type: 'string', example: 'John Doe')
                            ],
                            type: 'object'
                        ),
                        new OA\Property(property: 'startDate', type: 'string', format: 'date-time'),
                        new OA\Property(property: 'endDate', type: 'string', format: 'date-time'),
                        new OA\Property(property: 'status', type: 'string', example: 'active')
                    ],
                    type: 'object'
                )
            ]
        )
    )]
    #[OA\Response(
        response: 400,
        description: 'Données invalides',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'error', type: 'string', example: 'Missing required fields')
            ]
        )
    )]
    #[OA\Response(
        response: 404,
        description: 'Livre ou utilisateur non trouvé',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'error', type: 'string', example: 'Book not found')
            ]
        )
    )]
    public function createBooking(EntityManagerInterface $entityManager, Request $request): JsonResponse
    {
        $content = $request->getContent();
        $data = json_decode($content, true);

        if (!isset($data['bookId']) || !isset($data['userId']) || !isset($data['startDate']) || !isset($data['endDate']) || !isset($data['status'])) {
            return $this->json([
                'error' => 'Missing required fields: bookId, userId, startDate, endDate, status',
                'received' => array_keys($data ?? [])
            ], Response::HTTP_BAD_REQUEST);
        }

        $book = $entityManager->getRepository(Book::class)->find($data['bookId']);
        $user = $entityManager->getRepository(User::class)->find($data['userId']);

        if (!$book) {
            return $this->json(['error' => 'Book not found with ID: ' . $data['bookId']], Response::HTTP_NOT_FOUND);
        }

        if (!$user) {
            return $this->json(['error' => 'User not found with ID: ' . $data['userId']], Response::HTTP_NOT_FOUND);
        }

        try {
            $booking = new Booking();
            $booking
                ->setBook($book)
                ->setUser($user)
                ->setStartDate(new \DateTimeImmutable($data['startDate']))
                ->setEndDate(new \DateTimeImmutable($data['endDate']))
                ->setStatus($data['status']);

            $entityManager->persist($booking);
            $entityManager->flush();

            return $this->json([
                'message' => 'Booking created successfully',
                'booking' => [
                    'id' => $booking->getId(),
                    'book' => [
                        'id' => $booking->getBook()->getId(),
                        'title' => $booking->getBook()->getTitle()
                    ],
                    'user' => [
                        'id' => $booking->getUser()->getId(),
                        'name' => $booking->getUser()->getName()
                    ],
                    'startDate' => $booking->getStartDate()->format('Y-m-d H:i:s'),
                    'endDate' => $booking->getEndDate()->format('Y-m-d H:i:s'),
                    'status' => $booking->getStatus()
                ]
            ], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return $this->json(['error' => 'Failed to create booking: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/{id}', name: 'delete_booking', methods: ['DELETE'])]
    #[OA\Delete(
        path: '/booking/{id}',
        summary: 'Supprime une réservation',
        tags: ['Bookings']
    )]
    #[OA\Parameter(
        name: 'id',
        description: 'ID de la réservation à supprimer',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer', example: 1)
    )]
    #[OA\Response(
        response: 200,
        description: 'Réservation supprimée avec succès',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Booking deleted successfully')
            ]
        )
    )]
    #[OA\Response(
        response: 404,
        description: 'Réservation non trouvée',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'error', type: 'string', example: 'Booking not found')
            ]
        )
    )]
    public function deleteBooking(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $booking = $entityManager->getRepository(Booking::class)->find($id);

        if (!$booking) {
            return $this->json(['error' => 'Booking not found'], Response::HTTP_NOT_FOUND);
        }

        $entityManager->remove($booking);
        $entityManager->flush();

        return $this->json(['message' => 'Booking deleted successfully'], Response::HTTP_OK);
    }
}

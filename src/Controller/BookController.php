<?php

namespace App\Controller;

use App\Entity\Book;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/books', name: 'app_book')]
final class BookController extends AbstractController
{

    #[Route('/test', name:'_test')]
    public function index(EntityManagerInterface $em): Response
    {
        $book = new Book();

        $book->setTitle('Notre Dame de Paris')
            ->setIsbn('1234gdgdd567')
            ->setPublishedYear(1862);

        $em->persist($book);

        $em->flush();

        return $this->json([
            'success' => 'un livre a été ajouté',
            'content' => $book
        ], Response::HTTP_CREATED);
    }

    #[Route('/list', name: '_list', methods: ['GET'])]
    public function list(BookRepository $bookRepository): Response
    {
        $books = $bookRepository->findAll();

        return $this->json([
            'items' => $books
        ], Response::HTTP_OK, [], ['groups' => 'book:read']);
    }


    #[Route('/detail/{id}', name: '_detail', requirements: ['id' => '\d+'])]
    public function detail(Book $book): Response
    {
/*
        $book = $bookRepository->find($id);

        if (!$book) {
            //throw new NotFoundHttpException('Ressource non trouvée');
            throw $this->createNotFoundException('Ressource inconnue');
        }*/

        return $this->json($book, Response::HTTP_OK, [], ['groups' => 'book:read']);
    }

}

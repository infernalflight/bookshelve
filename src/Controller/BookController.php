<?php

namespace App\Controller;

use App\Dto\BookQuery;
use App\Entity\Book;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/books', name: 'app_book')]
final class BookController extends AbstractController
{

    #[Route('/test', name:'_test')]
    public function test(EntityManagerInterface $em): Response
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

    #[Route('/list/{page}', name: '_list', requirements: ['page' => '\d+'], defaults: ['page' => 1], methods: ['GET'])]
    public function list(
        BookRepository $bookRepository,
        int $page,
        #[MapQueryParameter(filter: \FILTER_VALIDATE_INT)] ?int $year,
        #[MapQueryParameter] ?string $title
    ): Response
    {
        //$books = $bookRepository->findAll();
        $limit = $this->getParameter('books_list_limit');
        $offset = ($page - 1) * $limit;

        $criterias = [];

        if ($year) $criterias['year'] = $year;
        if ($title) $criterias['title'] = $title;

        $books = $bookRepository->findBooksFromCriterias($limit, $offset, $criterias);

        //$books = $bookRepository->findBy($filters, ['title' => 'ASC'], $limit, $offset);

        return $this->json([
            'items' => $books
        ], Response::HTTP_OK, [], ['groups' => 'book:read']);
    }

    #[Route('/search/{page}', name: '_search', requirements: ['page' => '\d+'], defaults: ['page' => 1], methods: ['GET'])]
    public function search(int $page, BookRepository $bookRepository, #[MapQueryString] BookQuery $bookQuery): Response
    {
        $limit = $this->getParameter('books_list_limit');
        $offset = ($page - 1) * $limit;



        //$books = $bookRepository->findBooksFromDto($limit, $offset, $bookQuery);7

        //$books = $bookRepository->findCustomDql();

        $books = $bookRepository->findCustomRawSql();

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

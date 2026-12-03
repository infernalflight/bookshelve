<?php

namespace App\Controller;

use App\Dto\BookQuery;
use App\Dto\input\BookInput;
use App\Entity\Author;
use App\Entity\Book;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/books', name: 'app_book')]
final class BookController extends AbstractController
{

    public function __construct(
        private readonly EntityManagerInterface $em
    )
    {
    }

    #[Route('/list/{page}', name: '_list', requirements: ['page' => '\d+'], defaults: ['page' => 1], methods: ['GET'])]
    public function list(
        BookRepository                                          $bookRepository,
        int                                                     $page,
        #[MapQueryParameter(filter: \FILTER_VALIDATE_INT)] ?int $year,
        #[MapQueryParameter] ?string                            $title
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

    #[Route('/create', name: '_create', methods: ['POST'])]
    public function create(#[MapRequestPayload(validationGroups: ['post'])] BookInput $bookInput): Response
    {
        $book = new Book();
        $this->hydrate($book, $bookInput);

        $this->em->persist($book);
        $this->em->flush();

        return $this->json([], Response::HTTP_CREATED);
    }

    #[Route('/update/{id}', name: '_update', requirements: ['id' => '\d+'], methods: ['PUT'])]
    public function update(Book $book, #[MapRequestPayload(validationGroups: ['put'])] BookInput $bookInput): Response
    {
        $this->hydrate($book, $bookInput);
        $this->em->flush();

        return $this->json($book, Response::HTTP_OK, [], ['groups' => 'book:read']);
    }

    #[Route('/delete/{id}', name: '_delete', requirements: ['id' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Book $book): Response
    {
        $this->em->remove($book);
        $this->em->flush();

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

    private function hydrate(Book $book, BookInput $input): void
    {

        $author = $this->em->getRepository(Author::class)->find($input->authorId)
            ?? throw new UnprocessableEntityHttpException('Auteur inconnu');


        $book->setTitle($input->title)
            ->setIsbn($input->isbn)
            ->setPublishedYear($input->publishedYear)
            ->setAuthor($author);
    }


}

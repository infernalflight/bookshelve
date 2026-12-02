<?php

namespace App\Controller;

use App\Dto\output\AuthorOutput;
use App\Entity\Author;
use App\Entity\Book;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/authors', name: 'app_author')]
final class AuthorController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em
    ) {}

    #[Route('/list', name: '_list')]
    public function list(AuthorRepository $repository): Response
    {
        //$authors = $repository->findAll();

        $authors = $repository->getAllAuthorsWithBooks();

        return $this->json(
            array_map(AuthorOutput::fromEntity(...), $authors)
        );
    }

    #[Route('/detail/{id}', name: '_detail', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function index(Author $author): Response
    {
        return $this->json(AuthorOutput::fromEntity($author));

        //return $this->json($author, Response::HTTP_OK, [], ['groups' => 'author:read']);
    }

    #[Route('/delete/{id}', name: '_delete', requirements: ['id' => '\d+'], methods: ['DELETE'])]
    public function delete(Author $author): Response
    {
        if (!empty($author->getBooks())) {
            throw new ConflictHttpException('Impossible de supprimer un auteur qui a des livres.');
        }

        $this->em->remove($author);
        $this->em->flush();

        return $this->json([], Response::HTTP_NO_CONTENT);
    }
}

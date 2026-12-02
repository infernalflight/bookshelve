<?php

namespace App\Controller;

use App\Dto\output\AuthorOutput;
use App\Entity\Author;
use App\Repository\AuthorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/authors', name: 'app_author')]
final class AuthorController extends AbstractController
{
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
}

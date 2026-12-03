<?php

namespace App\Controller;

use App\Dto\input\LoanInput;
use App\Dto\output\LoanOutput;
use App\Entity\Loan;
use App\Repository\BookRepository;
use App\Repository\LoanRepository;
use App\Repository\MemberRepository;
use App\Service\LoanService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/loans', name: 'loan')]
class LoanController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly LoanRepository $loans,
        private readonly BookRepository $books,
        private readonly MemberRepository $members,
    ) {
    }

    #[Route('', name: '_index', methods: ['GET'])]
    public function index(Request $request, #[MapQueryParameter] ?bool $active): JsonResponse
    {
        $criteria = $active ? ['returnedAt' => null] : [];

        return $this->json(array_map(
            LoanOutput::fromEntity(...),
            $this->loans->findBy($criteria, ['borrowedAt' => 'DESC']),
        ));
    }

    #[Route('/{id}', name: '_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Loan $loan): JsonResponse
    {
        return $this->json(LoanOutput::fromEntity($loan));
    }

    #[Route('', name: '_create', methods: ['POST'])]
    public function create(#[MapRequestPayload] LoanInput $input, LoanService $loanService): JsonResponse
    {
        $book = $this->books->find($input->bookId)
            ?? throw new UnprocessableEntityHttpException(sprintf('Livre #%d introuvable.', $input->bookId));
        $member = $this->members->find($input->memberId)
            ?? throw new UnprocessableEntityHttpException(sprintf('Adhérent #%d introuvable.', $input->memberId));

        $loan = $loanService->borrow($book, $member);

        return $this->json(LoanOutput::fromEntity($loan), Response::HTTP_CREATED);
    }

    #[Route('/{id}/return', name: '_return', methods: ['PATCH'], requirements: ['id' => '\d+'])]
    public function giveBack(Loan $loan, LoanService $loanService): JsonResponse
    {
        $loan = $loanService->giveBack($loan);

        return $this->json(LoanOutput::fromEntity($loan));
    }

    #[Route('/{id}', name: '_delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    public function delete(Loan $loan): Response
    {
        $this->em->remove($loan);
        $this->em->flush();

        return new Response(status: Response::HTTP_NO_CONTENT);
    }
}

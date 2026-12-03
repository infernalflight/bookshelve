<?php

namespace App\Validator;

use App\Repository\BookRepository;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class UniqueBookEntityValidator extends ConstraintValidator
{
    public function __construct(
        private BookRepository $repository,
        private RequestStack $requestStack,
    ) {}

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (null === $value->isbn) {
            return;
        }

        // Nom du paramètre de route : adaptez ({id}, {book}, ...)
        $currentId = $this->requestStack->getCurrentRequest()?->attributes->get('id');

        $existing = $this->repository->findOneBy(['title' => $value->title, 'publishedYear' => $value->publishedYear]);

        if ($existing && (string) $existing->getId() !== (string) $currentId) {
            $this->context->buildViolation($constraint->message)
                ->atPath('title')
                ->addViolation();
        }
    }
}

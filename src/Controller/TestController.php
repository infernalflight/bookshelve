<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/test', name: 'app_test')]
#[IsGranted('ROLE_ADMIN')]
final class TestController extends AbstractController
{
    #[Route('', name: '')]
    public function index(Request $request): Response
    {

        // dd($request);

        // logique controlleur

        return $this->json([
            'message' => 'Welcome to your new controller!',
            'path' => 'src/Controller/TestController.php',
        ]);
    }

    #[Route('/detail/{page}/{mode}', name: '_show', requirements: ['page' => '\d+'], defaults: ['page' => 1, 'mode' => 'demo'], methods: ['GET'])]
    public function detail(
        int $page,
        string $mode,
        #[MapQueryParameter(filter: \FILTER_VALIDATE_REGEXP, options: ['regexp' => '/^.+@.+$/'])] ?string $token
    ): Response
    {

        /*$url = $this->generateUrl('app_test_show', ['page' => 42], UrlGeneratorInterface::ABSOLUTE_URL);

        return $this->json([
            'lien' => $url,
        ]);

        return $this->redirectToRoute('app_test');*/

        return new JsonResponse([
            'message' => "Bonjour. Page: $page. Token: $token",
        ]);
    }


}

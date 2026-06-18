<?php

namespace App\Controller;

use App\Entity\Article;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ArticleController extends AbstractController
{
    // GET
    #[Route('/api/articles', name: 'api_articles', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function index(): JsonResponse
    {
        $articles = [
            [
                'id' => 1,
                'titre' => 'Premier article',
                'contenu' => 'Contenu du premier article'
            ],
            [
                'id' => 2,
                'titre' => 'Deuxième article',
                'contenu' => 'Contenu du deuxième article'
            ],
            [
                'id' => 3,
                'titre' => 'Troisième article',
                'contenu' => 'Contenu du troisième article'
            ]
        ];

        return $this->json([
            'articles' => $articles
        ]);
    }

    //POST + Validator
    #[Route('/api/articles', name: 'create_article', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator
    ): JsonResponse {

        $data = json_decode($request->getContent(), true);

        $article = new Article();
        $article->setTitre($data['titre'] ?? '');
        $article->setContenu($data['contenu'] ?? '');

        $errors = $validator->validate($article);

        if (count($errors) > 0) {
            $messages = [];

            foreach ($errors as $error) {
                $messages[] = [
                    'field' => $error->getPropertyPath(),
                    'message' => $error->getMessage()
                ];
            }

            return $this->json([
                'status' => 'error',
                'errors' => $messages
            ], 400);
        }

        $entityManager->persist($article);
        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'article' => [
                'id' => $article->getId(),
                'titre' => $article->getTitre(),
                'contenu' => $article->getContenu()
            ]
        ], 201);
    }
}
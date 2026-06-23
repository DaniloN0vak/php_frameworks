<?php

namespace App\Controller\Api;

use App\Entity\Script;
use App\Repository\ScriptRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/scripts', name: 'api_scripts_')]
class ScriptController extends AbstractController
{
    //GET: Отримати всі скрипти
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(ScriptRepository $repository): JsonResponse
    {
        $scripts = $repository->findAll();
        $data = [];

        foreach ($scripts as $script) {
            $data[] = [
                'id' => $script->getId(),
                'title' => $script->getTitle(),
                'content' => $script->getContent(),
                'language' => $script->getLanguage(),
            ];
        }

        return new JsonResponse($data, Response::HTTP_OK);
    }

    //GET:Отримати один скрипт по ID
    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Script $script): JsonResponse
    {
        return new JsonResponse([
            'id' => $script->getId(),
            'title' => $script->getTitle(),
            'content' => $script->getContent(),
            'language' => $script->getLanguage(),
        ], Response::HTTP_OK);
    }

    //POST
    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $parameters = json_decode($request->getContent(), true);

        if (!isset($parameters['title'], $parameters['content'], $parameters['language'])) {
            return new JsonResponse(['error' => 'Missing required fields'], Response::HTTP_BAD_REQUEST);
        }

        $script = new Script();
        $script->setTitle($parameters['title']);
        $script->setContent($parameters['content']);
        $script->getLanguage($parameters['language']);
        $script->setLanguage($parameters['language']);

        $em->persist($script);
        $em->flush();

        return new JsonResponse(['status' => 'Script created!', 'id' => $script->getId()], Response::HTTP_CREATED);
    }

    //PATCH
    #[Route('/{id}', name: 'update', methods: ['PATCH'])]
    public function update(Script $script, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $parameters = json_decode($request->getContent(), true);

        if (isset($parameters['title'])) {
            $script->setTitle($parameters['title']);
        }
        if (isset($parameters['content'])) {
            $script->setContent($parameters['content']);
        }
        if (isset($parameters['language'])) {
            $script->setLanguage($parameters['language']);
        }

        $em->flush();

        return new JsonResponse(['status' => 'Script updated!'], Response::HTTP_OK);
    }

    //DELETE
    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(Script $script, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($script);
        $em->flush();

        return new JsonResponse(['status' => 'Script deleted!'], Response::HTTP_OK);
    }
}

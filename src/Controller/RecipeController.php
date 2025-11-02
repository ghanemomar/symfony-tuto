<?php

namespace App\Controller;

use App\Entity\Recipe;
use App\Form\RecipeType;
use App\Repository\RecipeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RecipeController extends AbstractController
{
     #[Route('/recipe', name: 'recipe.index')]
    public function index(Request $request, RecipeRepository $repository): Response
    {
        $recipes = $repository->findAll();

       return $this->render('recipe/index.html.twig', ['recipes' => $recipes]);
    }



    #[Route('/recipe/{slug}-{id}', name: 'recipe.show', requirements: ['slug' => '[a-z0-9-]+', 'id' => '\d+'])]
    public function show(Request $request, string $slug, int $id, RecipeRepository $repository): Response
    {
        $recipe = $repository->find($id);
        //si le slug ou l'id ne correspond pas il redirige vers la bonne route
        if ( $recipe->getSlug() !== $slug) {
            return $this->redirectToRoute('recipe.show', ['slug' => $recipe->getSlug(), 'id' => $recipe->getId()]);
        }
       return $this->render('recipe/show.html.twig', [
           'recipe' => $recipe
       ]);
    }

    #[Route('/recipe/{id}/edit', name:'recipe.edit', methods: ['GET', 'POST'] )]
    public function edit(Recipe $recipe, Request $request,  EntityManagerInterface $em): Response
    {
        $form = $this->createForm(RecipeType::class, $recipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            //mettre à jour la date de modification
            //$recipe->setCreatedAt(new \DateTimeImmutable());
            //$recipe->setUpdatedAt(new \DateTimeImmutable());

            //la function flush enregistre les modifications dans la base de données
            $em->flush();
            //pour afficher un message flash de success ou d'erreur
            $this->addFlash('success', 'la recette a bien été modifiée');
            return $this->redirectToRoute('recipe.index');
        }
        return $this->render('recipe/edit.html.twig', [
            'recipe' => $recipe, 
            'form' => $form
        ]);
    }

    #[Route('/recipe/create', name:'recipe.create')]
    public function create(Request $request, RecipeRepository $repository, EntityManagerInterface $em): Response
    {
        $recipe = new Recipe();
        $form = $this->createForm(RecipeType::class, $recipe);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {

            //mettre à jour la date de création et de modification
           // $recipe->setCreatedAt(new \DateTimeImmutable());
            //$recipe->setUpdatedAt(new \DateTimeImmutable());
            
            $em->persist($recipe);
            $em->flush();
            $this->addFlash('success', 'la recette a bien été créée');
            return $this->redirectToRoute('recipe.index');
        }
        return $this->render('recipe/create.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/recipe/{id}/delete', name:'recipe.delete', methods: ['DELETE'] )]
    public function delete(Recipe $recipe, EntityManagerInterface $em): Response
    {
        $em->remove($recipe);
        $em->flush();
        $this->addFlash('success', 'la recette a bien été supprimée');

        return $this->redirectToRoute('recipe.index');
    }

}

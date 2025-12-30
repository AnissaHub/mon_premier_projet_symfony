<?php

namespace App\Controller;

use App\Entity\Recipe;
use Symfony\Component\HttpFoundation\Request;
use App\Form\RecipeType;
use App\Repository\RecipeRepository;
use Doctrine\ORM\EntityManagerInterface;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class RecipeController extends AbstractController
{
    // Afficher la liste des recettes
    #[Route('/recettes', name: 'recipe.index')]
    public function index(RecipeRepository $repository): Response
    {
        $recipes = $repository->findAll();

        return $this->render('recipe/index.html.twig', [
            'recipes' => $recipes
        ]);
    }

    // Afficher une recette
    #[Route('/recette/{id}-{slug}', name: 'recipe.show', requirements: [
        'id' => '\d+',
        'slug' => '[a-z0-9\-]+'
    ])]
    public function show(int $id, string $slug, RecipeRepository $repository): Response
    {
        $recipe = $repository->find($id);

        if (!$recipe) {
            throw $this->createNotFoundException('Recette non trouvée');
        }

        // Redirection si le slug dans l'URL est différent du slug réel
        if ($recipe->getSlug() !== $slug) {
            return $this->redirectToRoute('recipe.show', [
                'id' => $recipe->getId(),
                'slug' => $recipe->getSlug()
            ]);
        }

        return $this->render('recipe/show.html.twig', [
            'recipe' => $recipe
        ]);
    }

    #[Route('/recette/{id}/edit', name: 'recipe.edit')]
    public function edit(Recipe $recipe, Request $request, EntityManagerInterface $em)
    {
        $form = $this->createForm(RecipeType::class, $recipe);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'La recette a été modifiée avec succès.');

            return $this->redirectToRoute('recipe.index');
        }
        return $this->render('recipe/edit.html.twig', [
            'recipe' => $recipe,
            'form' => $form->createView()
        ]);
    }



    #[Route('/recette/create', name: 'recipe.create')]
    public function create(Request $request, EntityManagerInterface $em)
    {
        $recipe = new Recipe;
        $form = $this->createForm(RecipeType::class, $recipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($recipe);  //Indique à Doctrine que $recipe est une nouvelle entité à enregistrer dans la base de données.
            $em->flush();           // Exécute réellement les requêtes SQL pour sauvegarder la recette dans la base de données.
            $this->addFlash('success', 'La recette a été ajouteé avec succès.');

            return $this->redirectToRoute('recipe.index');
        }

        return $this->render('recipe/create.html.twig', [

            'form' => $form->createView()
        ]);
    }


    #[Route('/recette/{id}/delete', name: 'recipe.delete')]
    public function delete(Recipe $recipe, Request $request, EntityManagerInterface $em)
    {

        $em->remove($recipe); // prépare la suppression
        $em->flush();         // exécute en base

        $this->addFlash('success', 'La recette a été supprimée avec succès.');

        return $this->redirectToRoute('recipe.index');
    }
}




























/*Nous avons créé un contrôleur Symfony (RecipeController) pour gérer l’affichage des recettes.
Nous avons défini une route dynamique avec des paramètres (id et slug) grâce à l’attribut #[Route].
L’URL /recette/{id}-{slug} permet d’accéder à une recette précise à partir de son identifiant et de son slug.
Symfony analyse l’URL, extrait automatiquement les valeurs de {id} et {slug}, puis les transmet au contrôleur.
Les paramètres de la route sont récupérés via $request->attributes->get().
Le slug rend l’URL lisible et optimisée pour le référencement, tandis que l’id garantit l’unicité de la recette.
Le nom de la route (recipe.show) sert à générer des liens dynamiques et à effectuer des redirections.
L’utilisation de dd() permet de vérifier et comprendre les données transmises lors du développement.*/
<?php

namespace App\Controller;

use App\Entity\Recipe;
use App\Form\RecipeType;
use App\Repository\RecipeRepository;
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
    public function edit(Recipe $recipe)
    {
        $form = $this->createForm(RecipeType::class, $recipe);

        return $this->render('recipe/edit.html.twig', [
            'recipe' => $recipe,
            'form' => $form
        ]);
    }
}
/*Nous avons créé un contrôleur Symfony (RecipeController) pour gérer l’affichage des recettes.
Nous avons défini une route dynamique avec des paramètres (id et slug) grâce à l’attribut #[Route].
L’URL /recette/{id}-{slug} permet d’accéder à une recette précise à partir de son identifiant et de son slug.
Symfony analyse l’URL, extrait automatiquement les valeurs de {id} et {slug}, puis les transmet au contrôleur.
Les paramètres de la route sont récupérés via $request->attributes->get().
Le slug rend l’URL lisible et optimisée pour le référencement, tandis que l’id garantit l’unicité de la recette.
Le nom de la route (recipe.show) sert à générer des liens dynamiques et à effectuer des redirections.
L’utilisation de dd() permet de vérifier et comprendre les données transmises lors du développement.
Si tu veux, je peux aussi te faire*/
<?php
namespace App\Controller;

use App\Entity\Article;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\ArticleType;
use App\Entity\Category;
use App\Form\CategoryType;


#[Route('/')]
class IndexController extends AbstractController
{
    #[Route('/category/newCat', name: 'new_category', methods: ['GET','POST'])]
public function newCategory(Request $request, EntityManagerInterface $entityManager): Response
{
    $category = new Category();
    $form = $this->createForm(CategoryType::class, $category);

    $form->handleRequest($request);
    if ($form->isSubmitted() && $form->isValid()) {
        $entityManager->persist($category);
        $entityManager->flush();
        return $this->redirectToRoute('new_category');
    }

    return $this->render('articles/newCategory.html.twig', [
        'form' => $form->createView()
    ]);
}
    // Homepage : liste des articles
    #[Route('/', name: 'article_list')]
    public function home(ArticleRepository $repo): Response
    {
        $articles = $repo->findAll();
        return $this->render('articles/index.html.twig', ['articles' => $articles]);
    }

    // Détails d'un article
    #[Route('/article/{id}', name: 'article_show', requirements: ['id' => '\d+'])]
    public function show(int $id, ArticleRepository $repo): Response
    {
        $article = $repo->find($id);
        if (!$article) throw $this->createNotFoundException('Article non trouvé.');

        return $this->render('articles/show.html.twig', ['article' => $article]);
    }

    // Ajouter un nouvel article
   #[Route('/article/new', name: 'new_article', methods: ['GET','POST'])]
public function new(Request $request, EntityManagerInterface $entityManager): Response
{
    $article = new Article();
    $form = $this->createForm(ArticleType::class, $article);

    $form->handleRequest($request);
    if ($form->isSubmitted() && $form->isValid()) {
        $entityManager->persist($article);
        $entityManager->flush();
        return $this->redirectToRoute('article_list');
    }

    return $this->render('articles/new.html.twig', [
        'form' => $form->createView()
    ]);
}

#[Route('/article/edit/{id}', name: 'edit_article', methods: ['GET','POST'], requirements: ['id' => '\d+'])]
public function edit(Request $request, int $id, EntityManagerInterface $entityManager, ArticleRepository $repo): Response
{
    $article = $repo->find($id);
    if (!$article) throw $this->createNotFoundException('Article non trouvé.');

    $form = $this->createForm(ArticleType::class, $article);

    $form->handleRequest($request);
    if ($form->isSubmitted() && $form->isValid()) {
        $entityManager->flush();
        return $this->redirectToRoute('article_list');
    }

    return $this->render('articles/edit.html.twig', [
        'form' => $form->createView()
    ]);
}

    // Supprimer un article
    #[Route('/article/delete/{id}', name: 'delete_article', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function delete(int $id, EntityManagerInterface $entityManager, ArticleRepository $repo): Response
    {
        $article = $repo->find($id);
        if (!$article) throw $this->createNotFoundException('Article non trouvé.');

        $entityManager->remove($article);
        $entityManager->flush();
        return $this->redirectToRoute('article_list');
    }

    // Ajouter un article rapide (optionnel)
    #[Route('/article/save', name: 'article_save')]
    public function save(EntityManagerInterface $entityManager): Response
    {
        $article = new Article();
        $article->setNom('Article 1');
        $article->setPrix('1000');

        $entityManager->persist($article);
        $entityManager->flush();

        return new Response('Article enregistré avec ID '.$article->getId());
    }
}

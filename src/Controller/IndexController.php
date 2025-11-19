<?php
namespace App\Controller;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\PropertySearch;
use App\Entity\CategorySearch;
use App\Entity\PriceSearch;
use App\Form\ArticleType;
use App\Form\CategoryType;
use App\Form\PropertySearchType;
use App\Form\CategorySearchType;
use App\Form\PriceSearchType;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/')]
class IndexController extends AbstractController
{
    // ------------------ HOME ------------------
 #[Route('/', name: 'article_list')]
public function home(Request $request, ArticleRepository $repo): Response
{
    // Récupérer tous les articles
    $articles = $repo->findAll();

    // Créer le formulaire de recherche par nom
    $propertySearch = new PropertySearch();
    $form = $this->createForm(PropertySearchType::class, $propertySearch);
    $form->handleRequest($request);

    // Filtrer si le formulaire est soumis
    if ($form->isSubmitted() && $form->isValid()) {
        $nom = $propertySearch->getNom();
        $articles = $nom ? $repo->findBy(['nom' => $nom]) : $repo->findAll();
    }

    // Passer la variable "form" à Twig
    return $this->render('articles/index.html.twig', [
        'articles' => $articles,
        'form' => $form->createView(),  // <-- très important !
    ]);
}

    // ------------------ Recherche par nom ------------------
    #[Route('/search/nom', name: 'search_by_name')]
    public function searchByName(Request $request, ArticleRepository $repo): Response
    {
        $articles = [];
        $propertySearch = new PropertySearch();
        $form = $this->createForm(PropertySearchType::class, $propertySearch);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $nom = $propertySearch->getNom();
            $articles = $nom ? $repo->findBy(['nom' => $nom]) : $repo->findAll();
        }

        return $this->render('articles/searchByName.html.twig', [
            'form' => $form->createView(),
            'articles' => $articles,
        ]);
    }

    // ------------------ Recherche par catégorie ------------------
    #[Route('/search/categorie', name: 'search_by_category')]
    public function searchByCategory(Request $request, CategoryRepository $catRepo): Response
    {
        $articles = [];
        $categorySearch = new CategorySearch();
        $form = $this->createForm(CategorySearchType::class, $categorySearch);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $category = $categorySearch->getCategory();
            $articles = $category ? $category->getArticles() : [];
        }

        return $this->render('articles/searchByCategory.html.twig', [
            'form' => $form->createView(),
            'articles' => $articles,
        ]);
    }

    // ------------------ Recherche par prix ------------------
    #[Route('/search/prix', name: 'search_by_price')]
    public function searchByPrice(Request $request, ArticleRepository $repo): Response
    {
        $articles = [];
        $priceSearch = new PriceSearch();
        $form = $this->createForm(PriceSearchType::class, $priceSearch);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $articles = $repo->findByPriceRange(
                $priceSearch->getMinPrice(),
                $priceSearch->getMaxPrice()
            );
        }

        return $this->render('articles/searchByPrice.html.twig', [
            'form' => $form->createView(),
            'articles' => $articles,
        ]);
    }

    // ------------------ CRUD CATEGORIES ------------------
    #[Route('/category/new', name: 'new_category', methods: ['GET','POST'])]
    public function newCategory(Request $request, EntityManagerInterface $em): Response
    {
        $category = new Category();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($category);
            $em->flush();
            return $this->redirectToRoute('new_category');
        }

        return $this->render('articles/newCategory.html.twig', [
            'form' => $form->createView()
        ]);
    }

    // ------------------ CRUD ARTICLES ------------------
    #[Route('/article/new', name: 'new_article', methods: ['GET','POST'])]
    public function newArticle(Request $request, EntityManagerInterface $em): Response
    {
        $article = new Article();
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($article);
            $em->flush();
            return $this->redirectToRoute('article_list');
        }

        return $this->render('articles/new.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/article/{id}', name: 'article_show', requirements: ['id' => '\d+'])]
    public function showArticle(int $id, ArticleRepository $repo): Response
    {
        $article = $repo->find($id);
        if (!$article) throw $this->createNotFoundException('Article non trouvé.');

        return $this->render('articles/show.html.twig', ['article' => $article]);
    }

    #[Route('/article/edit/{id}', name: 'edit_article', methods: ['GET','POST'], requirements: ['id' => '\d+'])]
    public function editArticle(Request $request, int $id, EntityManagerInterface $em, ArticleRepository $repo): Response
    {
        $article = $repo->find($id);
        if (!$article) throw $this->createNotFoundException('Article non trouvé.');

        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('article_list');
        }

        return $this->render('articles/edit.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/article/delete/{id}', name: 'delete_article', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function deleteArticle(int $id, EntityManagerInterface $em, ArticleRepository $repo): Response
    {
        $article = $repo->find($id);
        if (!$article) throw $this->createNotFoundException('Article non trouvé.');

        $em->remove($article);
        $em->flush();

        return $this->redirectToRoute('article_list');
    }
}

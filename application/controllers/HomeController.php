<?php

namespace Application\Controllers;

use Application\Model\{Category, Article};

class HomeController extends Controller
{
    public function index()
    {
        $categoryModel = new Category();
        $categories = $categoryModel->all();

        $articleModel = new Article();
        $articles = $articleModel->all();
        return $this->view("app.index", compact('categories', 'articles'));
    }

    public function show($articleId)
    {
        // for header section
        $categoryModel = new Category();
        $categories = $categoryModel->all();

        $articleModel = new Article();
        $article = $articleModel->find($articleId);

        // duplicate model creation, because $category will be null after invoke all() method!
        $categoryModel = new Category();
        $category = $categoryModel->find($article['cat_id']);

        return $this->view("app.category", compact('categories', 'category', 'article'));
    }

    public function category($categoryId)
    {
        // for header section
        $categoryModel = new Category();
        $categories = $categoryModel->all();

        // duplicate model creation, because $category will be null after invoke all() method!
        $categoryModel = new Category();
        $category = $categoryModel->find($categoryId);

        $categoryModel = new Category();
        $articles = $categoryModel->articles($categoryId);

        return $this->view("app.category", compact('categories', 'category', 'articles'));
    }
}

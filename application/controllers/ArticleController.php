<?php

namespace Application\Controllers;

use Application\Model\{Article,Category};

class ArticleController extends Controller
{
    public function index()
    {
        $articleModel = new Article();
        $articles = $articleModel->all();
        return $this->view("panel.article.index", compact("articles"));
    }

    public function create()
    {
        $categoryModel = new Category();
        $categories = $categoryModel->all();
        return $this->view("panel.article.create", compact('categories'));
    }

    public function store() {
        $articleModel = new Article();
        $articleModel->insert($_POST);
        return $this->redirect('article');
    }

    public function show($id) {}

    public function edit($id) {
        $articleModel = new Article();
        $categoryModel = new Category();

        $categories = $categoryModel->all();
        $article = $articleModel->find($id);

        return $this->view("panel.article.create", compact('categories', 'article'));
    }

    public function update($id) {
        $articleModel = new Article();
        $articleModel->update($id, $_POST);
        return $this->redirect('article');
    }

    public function destroy($id) {
        $articleModel = new Article();
        $articleModel->delete($id);
        return $this->back();
    }
}

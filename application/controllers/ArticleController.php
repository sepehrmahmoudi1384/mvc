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

    public function store() {}

    public function show($id) {}

    public function edit($id) {}

    public function update($id) {}

    public function destroy($id) {}
}

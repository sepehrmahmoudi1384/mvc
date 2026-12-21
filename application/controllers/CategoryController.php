<?php

namespace Application\Controllers;

use Application\Model\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categoryModel = new Category();
        $categories = $categoryModel->all();
        return $this->view('panel.category.index', compact('categories'));
    }

    public function create()
    {
        return $this->view('panel.category.create');
    }

    public function store()
    {
        $categoryModel = new Category();
        $categoryModel->insert($_POST);
        return $this->redirect('category');
    }

    public function show($id) {}

    public function edit($id)
    {
        $categoryModel = new Category();
        $category = $categoryModel->find($id);
        return $this->view('panel.category.edit', compact('category'));
    }

    public function update($id)
    {
        $categoryModel = new Category();
        $categoryModel->update($id, $_POST);
        return $this->redirect('category');
    }

    public function destroy($id)
    {
        $categoryModel = new Category();
        $categoryModel->delete($id);
        return $this->back();
    }
}

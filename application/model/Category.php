<?php

namespace Application\Model;

class Category extends Model
{
    public function all()
    {
        $query = "SELECT * FROM `articles`";
        $categories = $this->query($query)->fetchAll();
        $this->closeConnection();
        return $categories;
    }

    public function articles(int $cat_id)
    {
        $query = "SELECT * FROM `categories` WHERE cat_id=?";
        $categories = $this->query($query, [$cat_id])->fetch();
        $this->closeConnection();
        return $categories;
    }

    public function find($id) {}

    public function insert($id, $values) {}

    public function delete($id) {}
}

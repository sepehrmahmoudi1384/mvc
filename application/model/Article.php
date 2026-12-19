<?php

namespace Application\Model;

class Article extends Model
{
    public function all()
    {
        $query = "SELECT * FROM `categories`";
        $categories = $this->query($query)->fetchAll();
        $this->closeConnection();
        return $categories;
    }

    public function find($id)
    {}

    public function insert($id, $values)
    {
    }

    public function delete($id)
    {
    }
}
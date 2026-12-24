<?php

namespace Application\Model;

class Category extends Model
{
    public function all()
    {
        $query = "SELECT * FROM `categories`";
        $categories = $this->query($query)->fetchAll();
        $this->closeConnection();
        return $categories;
    }

    public function articles(int $cat_id)
    {
        $query = "SELECT * FROM `articles` WHERE cat_id=?";
        $categories = $this->query($query, array($cat_id))->fetchAll();
        $this->closeConnection();
        return $categories;
    }

    public function find(int $id)
    {
        $query = "SELECT * FROM `categories` WHERE id=?";
        $categories = $this->query($query, [$id])->fetch();
        $this->closeConnection();
        return $categories;
    }

    public function insert(array $values)
    {
        $query = "INSERT INTO categories (name, description, created_at) VALUES (?,?,NOW())";
        $this->execute($query, array_values($_POST));
        $this->closeConnection();
    }

    public function update(int $id, array $values)
    {
        $query = "UPDATE categories SET name=?, description=? WHERE id=?";
        $this->execute($query, array_merge(array_values($values), [$id]));
        $this->closeConnection();
    }

    public function delete(int $id)
    {
        $query = "DELETE FROM categories WHERE id=?";
        $this->execute($query, [$id]);
        $this->closeConnection();
    }
}

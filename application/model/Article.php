<?php

namespace Application\Model;

class Article extends Model
{
    public function all()
    {
        $query = "SELECT * FROM articles";
        $articles = $this->query($query)->fetchAll();
        $this->closeConnection();
        return $articles;
    }

    public function find(int $id)
    {
        $query = "SELECT 
                articles.*,
                (SELECT name FROM categories WHERE articles.cat_id=categories.id) category  
            FROM articles
            WHERE id=?";

        $article = $this->query($query, [$id])->fetch();
        $this->closeConnection();
        return $article;
    }

    public function insert(array $values)
    {
        $query = "INSERT INTO articles(title, cat_id, body, created_at) 
            VALUES(?,?,?,NOW())";
        $this->execute($query, array_values($values));
        $this->closeConnection();
    }

    public function update(int $id, array $values)
    {
        $query = "UPDATE articles SET title=?, cat_id=?, body=? WHERE id=?";
        $this->execute($query, array_merge(array_values($values), [$id]));
        $this->closeConnection();
    }

    public function delete(int $id) 
    {
        $query = "DELETE FROM articles WHERE id=?";
        $this->execute($query, [$id]);
        $this->closeConnection();
    }
}

<?php
namespace App\Models;

use App\Model;

class Category extends Model 
{
    public function getAll()
    {
        $sql="SELECT *
        FROM categories";
        $stmt=$this->connection->executeQuery($sql);
        return $stmt->fetchAllAssociative();
    }
}
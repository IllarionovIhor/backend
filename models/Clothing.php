<?php

namespace models;

use core\DataBase;

class Clothing
{
    protected $db;
    protected $table = 'items';
    protected $allowedGenders = ['female', 'male', 'unisex'];

    public function __construct()
    {
        $this->db = new DataBase();
    }

    public function addClothing($image, $name, $description, $category_id, $gender = 'unisex')
    {
        if (!in_array($gender, $this->allowedGenders, true)) {
            $gender = 'unisex';
        }
        $row = ['image' => $image, 'name' => $name, 'description'=>$description, 'gender' => $gender, 'category_id'=>$category_id];
        return $this->db->insert($this->table, $row);
    }

    public function getAllClothing($gender = null)
    {
        // Get items that haven't been booked (not in users_items table with clothing_id)
        $sql = "SELECT i.* FROM {$this->table} i 
                LEFT JOIN users_items ui ON i.id = ui.clothing_id 
                WHERE ui.clothing_id IS NULL";
        
        if ($gender !== null && in_array($gender, $this->allowedGenders, true)) {
            $sql .= " AND i.gender = '" . $gender . "'";
        }
        
        return $this->db->query($sql);
    }

    public function updateClothing($id, $data)
    {
        $where = ['id' => $id];
        return $this->db->update($this->table, $data, $where);
    }

    public function deleteClothing($id)
    {
        $clothing = $this->getClothingById($id);
        if (!$clothing) {
            return false;
        }
        $where = ['id' => $id];
        return $this->db->delete($this->table, $where);
    }

    public function getClothingById($id)
    {
        $where = ['id' => $id];
        $items = $this->db->select('items', '*', $where);
        if (!empty($items)) {
            return $items[0];
        } else {
            return null;
        }
    }

    public function getClothingByCategory($categoryId, $gender = null)
    {
        $where = ['category_id' => $categoryId];
        if ($gender !== null && in_array($gender, $this->allowedGenders, true)) {
            $where['gender'] = $gender;
        }
        return $this->db->select($this->table, '*', $where);
    }
}

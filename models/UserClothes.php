<?php

namespace models;

use core\DataBase;

class UserClothes
{
    protected $db;
    protected $table = 'users_items';

    public function __construct()
    {
        $this->db = new DataBase();
    }
    public function addFavouriteClothing($userId, $clothingId, $image, $name, $description, $categoryId, $gender = 'unisex')
    {
        $row = [
            'users_id' => $userId,
            'clothing_id' => $clothingId,
            'image' => $image,
            'name' => $name,
            'description' => $description,
            'gender' => $gender,
            'category_id' => $categoryId
        ];
        return $this->db->insert($this->table, $row);
    }
    public function deleteFavouriteClothing($userId, $clothingId)
    {
        $where = ['users_id' => $userId, 'clothing_id'=>$clothingId];
        return $this->db->delete($this->table, $where);
    }
    public function getClothingById($id)
    {
        $where = ['clothing_id' => $id];
        $items = $this->db->select('users_items', '*', $where);
        if (!empty($items)) {
            return $items;
        } else {
            return [];
        }
    }
    public function isFavouriteClothing($userId, $clothingId)
    {
        $where = ['users_id' => $userId, 'clothing_id' => $clothingId];
        $res = $this->db->select($this->table,'*', $where);
        return !empty($res);

    }
    public function getAll($userId)
    {
        $where = ['users_id' => $userId];
        return $this->db->select($this->table, '*', $where);
    }
    public function getClothingWithUsers()
    {
        $sql = 'SELECT users_items.id, users.email as user_email, users_items.name as clothing_name
            FROM users_items
            JOIN users ON users_items.users_id = users.id';
        $res = $this->db->query($sql);
        return $res;
    }

}

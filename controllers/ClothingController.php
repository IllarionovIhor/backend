<?php

namespace controllers;
use models\User;
use models\Clothing;
use core\Controller;
use models\Category;
use models\UserClothes;

class ClothingController extends Controller
{
    private $allowedGenders = ['female', 'male', 'unisex'];

    public function actionAdd()
    {
        $user = new User();
        if (!$user->isAdmin()) {
            return $this->redirect('/');
        }
        $categoryModel = new Category();
        $categories = $categoryModel->getAllCategory();
        if ($this->Post) {
            $image = $_FILES['image'];
            $name = isset($_POST['name']) ? $_POST['name'] : '';
            $description = isset($_POST['description']) ? $_POST['description'] : '';
            $categoryId = isset($_POST['category']) ? intval($_POST['category']) : null;
            $gender = isset($_POST['gender']) ? $_POST['gender'] : 'unisex';
            if (!in_array($gender, $this->allowedGenders, true)) {
                $gender = 'unisex';
            }
            if ($image['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/';
                $photo = $uploadDir . basename($image['name']);
                if (move_uploaded_file($image['tmp_name'], $photo)) {
                    $clothingModel = new Clothing();
                    if ($clothingModel->addClothing($photo, $name, $description,  $categoryId, $gender)) {
                        return $this->redirect('get');
                    }
                }
                return [
                    'Content' => $this->template->getHtml('views/clothing/add.php', ['categories' => $categories]),
                    'Title' => "Add Item"
                ];
            }
        }
        return [
            'Content' => $this->template->getHtml('views/clothing/add.php', ['categories' => $categories]),
            'Title' => "Add Item"
        ];
    }
    public function actionUpdate($params)
    {
        $id = isset($params[0]) ? intval($params[0]) : null;
        $user = new User();
        if (!$user->isAdmin()) {
            return $this->redirect('/');
        }
        $categoryModel = new Category();
        $categories = $categoryModel->getAllCategory();
        $clothingModel = new Clothing();
        $clothing = $clothingModel->getClothingById($id);
        if ($this->Post) {
            $image = $_FILES['image'];
            $name = isset($_POST['name']) ? $_POST['name'] : '';
            $description = isset($_POST['description']) ? $_POST['description'] : '';
            $categoryId = isset($_POST['category']) ? intval($_POST['category']) : null;
            $gender = isset($_POST['gender']) ? $_POST['gender'] : null;
            $updateData = [];
            if ($name !== '') {
                $updateData['name'] = $name;
            }
            if ($description !== '') {
                $updateData['description'] = $description;
            }
            if ($categoryId !== null) {
                $updateData['category_id'] = $categoryId;
            }
            if ($gender !== null && in_array($gender, $this->allowedGenders, true)) {
                $updateData['gender'] = $gender;
            }
            if ($image['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/';
            }
            if (!empty($updateData)) {
                if ($clothingModel->updateClothing($id, $updateData)) {
                    return $this->redirect('/clothing/get');
                }
            }
        }
        return [
            'Content' => $this->template->getHtml('views/clothing/update.php', ['categories' => $categories]),
            'Title' => "Edit Item"
        ];
    }

    public function actionGet()
    {
        $clothingModel = new Clothing();
        $selectedGender = isset($_GET['gender']) ? $_GET['gender'] : '';
        if (!in_array($selectedGender, $this->allowedGenders, true)) {
            $selectedGender = '';
        }
        $clothing = $clothingModel->getAllClothing($selectedGender !== '' ? $selectedGender : null);
        return [
            'Content' => $this->template->getHtml('views/clothing/get.php', ['clothing' => $clothing, 'selectedGender' => $selectedGender]),
            'Title' => "Items",
            'ShowButtons' => [
                ['content' => "Додати річ", 'URL' => "/clothing/add"]
            ],
        ];
    }
    public function actionDelete($params)
    {
        $id = isset($params[0]) ? intval($params[0]) : null;
        $user = new User();
        if (!$user->isAdmin()) {
            return $this->redirect('/');
        }
        if ($id) {
            $clothingModel = new Clothing();
            $clothingModel->getClothingById($id);
            $clothingModel->deleteClothing($id);
        }
        return [
            'Content' => $this->template->getHtml(),
            'Title' => "Delete",
        ];
    }

}

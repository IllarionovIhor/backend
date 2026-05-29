<?php

namespace controllers;

use core\Core;
use models\Clothing;
use models\User;
use models\UserClothes;

class MyController extends \core\Controller
{

    public function actionView()
    {
        $user = new User();
        if (!($user->isLogged())) {
            return $this->redirect('/');
        }
        $userId = Core::getInstance()->session->get('user')['id'];
        if ($userId) {
            $userClothes = new UserClothes();
            $favouriteClothing = $userClothes->getAll($userId);
        } else {
            $favouriteClothing = [];
        }
        return [
            'Content' => $this->template->getHtml('views/my/view.php', ['favouriteClothing' => $favouriteClothing]),
            'Title' => "My Reservations"
        ];
    }
    public function actionClothing($params)
    {
        $id = isset($params[0]) ? intval($params[0]) : null;
        $user = new User();
        if ($user->isLogged()) {
            $userId = Core::getInstance()->session->get('user')['id'];
            if ($id && $userId) {
                $userClothes = new UserClothes();
                $clothing = new Clothing();
                if (!$userClothes->isFavouriteClothing($userId, $id)) {
                    $clothingData = $clothing->getClothingById($id);
                    if ($clothingData) {
                        $userClothes->addFavouriteClothing(
                            $userId,
                            $id,
                            $clothingData['image'],
                            $clothingData['name'],
                            $clothingData['description'],
                            $clothingData['category_id'],
                            $clothingData['gender']
                        );
                        // $clothing->deleteClothing($id);
                    }
                }
                return $this->redirect('/my/view');
            }
        }
        return $this->redirect('/');
    }

    public function actionDelete($params)
    {
        $user = new User();
        if ($user->isLogged()) {
            $userId = Core::getInstance()->session->get('user')['id'];
            $clothingId = isset($params[0]) ? intval($params[0]) : null;
            
            if ($clothingId && $userId) {
                $userClothes = new UserClothes();
                // Debug: check if the booking exists
                $booking = $userClothes->getClothingById($clothingId);
                // Delete the booking
                $result = $userClothes->deleteFavouriteClothing($userId, $clothingId);
            }
        }
        return $this->redirect('/my/view');
    }
    public function actionReport()
 {
    $user = new User();
    if (!($user->isAdmin())) {
        return $this->redirect('/');
    }
        $userClothes = new UserClothes();
        $favouriteClothing = $userClothes->getClothingWithUsers();

    return [
        'Content' => $this->template->getHtml('views/my/report.php', ['favouriteClothing' => $favouriteClothing]),
        'Title' => "Issue Report"
    ];
 }

}

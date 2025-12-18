<?php
namespace App\Controller;

use App\Controller;
use App\Model\CategoryModel;

class CategoryController extends Controller {
    private $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function showAllCategory(){
        session_start();
        $account = $_SESSION['user'];
        $categories = $this->categoryModel->getAllCategory();
        // $this->render('playlist/playlist-list', ['playlists' => $playlist]);
    }
    public function create(){
        session_start();

        $nameCategory = $_POST['nameCategory'] ?? '';

        if ($nameCategory != '') {
            $this->categoryModel->createNewCategory($nameCategory);
        }

        header('Location: /Category');
        exit();
    }

    public function deleteCategory($idCategory){
        $this->categoryModel->deleteCategory($idCategory);
        header('Location: /Category');
        exit();
    }

    public function update(){
        $idCategory = $_POST['idCategory'] ?? 0;
        $nameCategory = $_POST['nameCategory'] ?? '';

        if ($idCategory && $nameCategory != '') {
            $this->categoryModel->updateCategory($idCategory, $nameCategory);
        }

        header('Location: /Category');
        exit();
    }

}

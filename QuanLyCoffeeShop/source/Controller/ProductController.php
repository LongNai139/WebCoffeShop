<?php

namespace App\Controller;

use App\Model\ProductModel;
use App\Controller;
use App\Model\CategoryModel;

class ProductController extends Controller{
    private $productModel;
    private $categoryModel;
    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function productList(){
        $products = $this->productModel->getAllProduct();
        // $this->render('songs/song-list', ['songs' => $songs, 'genres' => $genres]);
    }

    public function search(){
        $key = $_POST['key'];
        $products = $this->productModel->search($key);
        // $this->render('songs/song-list', ['songs' => $songs, 'genres' => $genres]);
    }
    public function create(){
        $name = $_POST['nameProduct'] ?? '';
        $price = $_POST['priceProduct'] ?? 0;
        $photo = $_POST['photo'] ?? '';
        $category = $_POST['IDCategory'] ?? 0;

        if ($name != '') {
            $this->productModel->createNewProduct($name, $price, $photo, $category);
        }

        header('Location: /Product');
        exit();
    }

    public function update(){
        $id = $_POST['IDProduct'] ?? 0;
        $name = $_POST['nameProduct'] ?? '';
        $price = $_POST['priceProduct'] ?? 0;
        $photo = $_POST['photo'] ?? '';
        $category = $_POST['IDCategory'] ?? 0;

        if ($id && $name != '') {
            $this->productModel->updateProduct($id, $name, $price, $photo, $category);
        }

        header('Location: /Product');
        exit();
    }

    public function delete($idProduct){
        $this->productModel->deleteProduct($idProduct);
        header('Location: /Product');
        exit();
    }

}
?>
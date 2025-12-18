<?php
namespace App\Model;

class ProductModel{
    private $mysqli;

    public function __construct()
    {
        $host = DB_HOST;
        $username = DB_USER;
        $password = DB_PASSWORD;
        $database = DB_NAME;

        $this->mysqli = new \mysqli($host, $username, $password, $database);

        // Check connection
        if ($this->mysqli->connect_error) {
            die("Connection failed: " . $this->mysqli->connect_error);
        }
    }

    public function getAllProduct(){
        $result = $this->mysqli->query(
            "SELECT * FROM SanPham WHERE DaXoa = 0"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }



    public function createNewProduct($nameProduct, $priceProduct, $photo, $IDCategory){
        return $this->mysqli->query(
            "INSERT INTO SanPham (TenSanPham, Gia, Anh, IDDanhMuc) 
            VALUES ('$nameProduct', '$priceProduct', '$photo', '$IDCategory')"
        );
    }


    public function deleteProduct($IDProduct){
        return $this->mysqli->query(
            "UPDATE SanPham 
             SET DaXoa = 1 
             WHERE IDSanPham = '$IDProduct'"
        );
    }

    public function updateProduct($IDProduct, $newNameProduct, $newPriceProduct, $newPhoto, $IDCategory){
        return $this->mysqli->query(
            "UPDATE SanPham 
             SET TenSanPham = '$newNameProduct',
             Gia = '$newPriceProduct',
             Anh = '$newPhoto',
             IDDanhMuc = '$IDCategory'
         WHERE IDSanPham = '$IDProduct'"
        );
    }
    public function search($key){
        $result = $this->mysqli->query(
            "SELECT IDSanPham, TenSanPham, Gia, Anh 
             FROM SanPham 
             WHERE DaXoa = 0 AND TenSanPham LIKE '%$key%'"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

}
?>
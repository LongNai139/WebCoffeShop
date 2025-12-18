<?php
namespace App\Model;

class CategoryModel{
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

    public function getAllCategory(){
        $result = $this->mysqli->query(
            "SELECT * FROM DanhMuc WHERE DaXoa = 0"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }



    public function createNewCategory($nameCategory){
        return $this->mysqli->query("INSERT INTO DanhMuc (TenDanhMuc) VALUES ('$nameCategory')");
    }

    public function deleteCategory($IDCategory){
        return $this->mysqli->query(
            "UPDATE DanhMuc 
             SET DaXoa = 1 
             WHERE IDDanhMuc = '$IDCategory'"
        );
    }

    public function updateCategory($IDCategory, $newNameCategory){
    return $this->mysqli->query(
        "UPDATE DanhMuc 
         SET TenDanhMuc = '$newNameCategory' 
         WHERE IDDanhMuc = '$IDCategory'"
    );
}

}
?>
<?php
class ProductController {
    private $productModel;

    public function __construct($db) {
        $this->productModel = new Product($db);
    }

    public function index() {
        $stmt = $this->productModel->read();
        include 'views/products/index.php';
    }

    public function create() {
        if($_POST) {
            $this->productModel->name = $_POST['name'];
            $this->productModel->price = $_POST['price'];
            $this->productModel->category = $_POST['category'];

            if($this->productModel->create()) {
                header("Location: index.php");
            } else {
                echo "<div class='alert alert-danger'>Não foi possível criar o produto.</div>";
            }
        }
        include 'views/products/create.php';
    }

    public function edit() {
        $this->productModel->id = $_GET['id'];
        
        if($_POST) {
            $this->productModel->name = $_POST['name'];
            $this->productModel->price = $_POST['price'];
            $this->productModel->category = $_POST['category'];

            if($this->productModel->update()) {
                header("Location: index.php");
            } else {
                echo "<div class='alert alert-danger'>Não foi possível atualizar o produto.</div>";
            }
        } else {
            $this->productModel->readOne();
        }
        include 'views/products/edit.php';
    }

    public function delete() {
        $this->productModel->id = $_GET['id'];
        if($this->productModel->delete()) {
            header("Location: index.php");
        } else {
            echo "<div class='alert alert-danger'>Não foi possível excluir o produto.</div>";
        }
    }
}
?>
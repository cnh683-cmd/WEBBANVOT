<?php

require_once __DIR__ . '/../Model/Supplier.php';

class SupplierController {

    private $model;

    public function __construct($db){
        $this->model = new Supplier($db);
    }

    // danh sách
    public function index(){

        $suppliers = $this->model->listAll();

        include __DIR__ . '/../View/supplier_list.php';
    }

    // thêm
    public function add(){

        $this->model->add(
            $_POST['ten'],
            $_POST['sdt'],
            $_POST['diachi'],
            $_POST['email']
        );

        header("Location: index.php?action=supplier");
        exit();
    }

    // sửa
    public function edit(){

        $this->model->update(
            $_POST['mancc'],
            $_POST['ten'],
            $_POST['sdt'],
            $_POST['diachi'],
            $_POST['email']
        );

        header("Location: index.php?action=supplier");
        exit();
    }

    // xóa
    public function delete(){

        $this->model->delete($_GET['id']);

        header("Location: index.php?action=supplier");
        exit();
    }

}
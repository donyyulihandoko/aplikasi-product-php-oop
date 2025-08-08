<?php

use Config\Database;
use Repository\ProductRepositoryImpl;
use Service\ProductServiceImpl;
use View\ProductView;

require_once __DIR__ . "/Entity/Product.php";
require_once __DIR__ . "/Helper/InputHelper.php";
require_once __DIR__ . "/Repository/ProductRepository.php";
require_once __DIR__ . "/Service/ProductService.php";
require_once __DIR__ . "/View/ProductView.php";
require_once __DIR__ . "/Config/Database.php";

$connection = Database::getConnection();
$productRepository = new ProductRepositoryImpl($connection);
$productService = new ProductServiceImpl($productRepository);
$productView = new ProductView($productService);
$productView->viewShowProduct();

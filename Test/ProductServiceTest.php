<?php
require_once __DIR__ . "/../Repository/ProductRepository.php";
require_once __DIR__ . "/../Service/ProductService.php";
require_once __DIR__ . "/../Entity/Product.php";
require_once __DIR__ . "/../Config/Database.php";

use Config\Database;
use Entity\Product;
use Repository\ProductRepositoryImpl;
use Service\ProductServiceImpl;

function testShowProduct()
{
    $connection = Database::getConnection();
    $productRepository = new ProductRepositoryImpl($connection);
    $productService = new ProductServiceImpl($productRepository);
    $productService->showProduct();
}

function testAddProduct()
{
    $connection = Database::getConnection();
    $productRepository = new ProductRepositoryImpl($connection);
    $productService = new ProductServiceImpl($productRepository);
    $productService->addProduct("Product1");
    $productService->addProduct("Product1");
    $productService->addProduct("Product1");
    $productService->addProduct("Product1");
}

// testAddProduct();
// testShowProduct();

function testRemoveProduct()
{
    $connection = Database::getConnection();
    $productRepository = new ProductRepositoryImpl($connection);
    $productService = new ProductServiceImpl($productRepository);
    $productService->removeProduct(6);
    $productService->removeProduct(5);
    $productService->removeProduct(4);
    $productService->removeProduct(3);
    $productService->removeProduct(2);
    $productService->removeProduct(1);
}

testRemoveProduct();

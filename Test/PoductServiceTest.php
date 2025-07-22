<?php
require_once __DIR__ . "/../Repository/ProductRepository.php";
require_once __DIR__ . "/../Service/ProductService.php";
require_once __DIR__ . "/../Entity/Product.php";

use Entity\Product;
use Repository\ProductRepositoryImpl;
use Service\ProductServiceImpl;

function testShowProduct()
{

    $productRepository = new ProductRepositoryImpl;
    $productService = new ProductServiceImpl($productRepository);
    // testing injeksi manual ke database
    // $productRepository->product[1] = new Product("Product1");
    // $productRepository->product[2] = new Product("Product2");
    // $productRepository->product[3] = new Product("Product3");
    // $productRepository->product[4] = new Product("Product4");

    $productService->showProduct();
}

function testAddProduct()
{

    $productRepository = new ProductRepositoryImpl;
    $productService = new ProductServiceImpl($productRepository);
    $productService->addProduct("Product1");
    $productService->addProduct("Product1");
    $productService->addProduct("Product1");
    $productService->addProduct("Product1");

    $productService->showProduct();
}

function testRemoveProduct()
{

    $productRepository = new ProductRepositoryImpl;
    $productService = new ProductServiceImpl($productRepository);
    $productService->addProduct("Product1");
    $productService->addProduct("Product2");
    $productService->addProduct("Product3");
    $productService->addProduct("Product4");

    $productService->showProduct();
    $productService->removeProduct(1);
    $productService->showProduct();
    $productService->removeProduct(2);
}


testRemoveProduct();

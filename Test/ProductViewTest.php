<?php
require_once __DIR__ . "/../Repository/ProductRepository.php";
require_once __DIR__ . "/../Service/ProductService.php";
require_once __DIR__ . "/../Entity/Product.php";
require_once __DIR__ . "/../View/ProductView.php";
require_once __DIR__ . "/../Helper/InputHelper.php";



use Entity\Product;
use Repository\ProductRepositoryImpl;
use Service\ProductServiceImpl;
use View\ProductView;

function testViewShowProduct()
{
    $productRepository = new ProductRepositoryImpl;
    $productService = new ProductServiceImpl($productRepository);
    $productView = new ProductView($productService);
    // testing injeksi manual ke database
    $productRepository->product[1] = new Product("Product1");
    $productRepository->product[2] = new Product("Product2");
    $productRepository->product[3] = new Product("Product3");
    $productRepository->product[4] = new Product("Product4");

    $productView->viewShowProduct();
}

function testViewAddProduct()
{
    $productRepository = new ProductRepositoryImpl;
    $productService = new ProductServiceImpl($productRepository);
    $productView = new ProductView($productService);
    // testing injeksi manual ke database
    $productRepository->product[1] = new Product("Product1");
    $productRepository->product[2] = new Product("Product2");
    $productRepository->product[3] = new Product("Product3");
    $productRepository->product[4] = new Product("Product4");
    $productService->showProduct();

    $productView->viewAddProduct();
    $productService->showProduct();
}

function testViewRemoveProduct()
{
    $productRepository = new ProductRepositoryImpl;
    $productService = new ProductServiceImpl($productRepository);
    $productView = new ProductView($productService);
    // testing injeksi manual ke database
    $productRepository->product[1] = new Product("Product1");
    $productRepository->product[2] = new Product("Product2");
    $productRepository->product[3] = new Product("Product3");
    $productRepository->product[4] = new Product("Product4");
    $productService->showProduct();

    $productView->viewRemoveProduct();
    $productService->showProduct();
}
testViewRemoveProduct();

<?php

namespace Service {

    use Entity\Product;
    use Repository\ProductRepository;

    interface ProductService
    {
        public function showProduct(): void;
        public function addProduct(string $product): void;
        public function removeProduct(int $number): void;
    }

    class ProductServiceImpl implements ProductService
    {
        private ProductRepository $productRepository;

        public function __construct(ProductRepository $productRepository)
        {
            $this->productRepository = $productRepository;
        }

        public function showProduct(): void
        {
            echo "Todolist" . PHP_EOL;
            $products = $this->productRepository->findAll();

            foreach ($products as $value) {
                echo $value->getId() . ". " . $value->getProduct() . PHP_EOL;
            }
        }

        public function addProduct(string $product): void
        {
            $product = new Product($product);
            $this->productRepository->save($product);

            echo "Berhasil Menambah Product" . PHP_EOL;
        }

        public function removeProduct(int $number): void
        {
            if ($this->productRepository->remove($number)) {
                echo "Berhasil Menghapus Data Product" . PHP_EOL;
            } else {
                echo "Gagal Menghapus Data Product" . PHP_EOL;
            }
        }
    }
}

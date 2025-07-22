<?php

namespace View {

    use Helper\InputHelper;
    use Service\ProductService;

    class ProductView
    {
        private ProductService $productService;

        public function __construct(ProductService $productService)
        {
            $this->productService = $productService;
        }

        public function viewShowProduct()
        {
            while (true) {
                $this->productService->showProduct();
                echo "Pilihan 1. Tambah Product" . PHP_EOL;
                echo "Pilihan 2. Hapus Product" . PHP_EOL;
                echo "Pilihan x. Keluar" . PHP_EOL;

                $pilihan = InputHelper::input("Pilihan");
                if ($pilihan == 1) {
                    $this->viewAddProduct();
                } elseif ($pilihan == 2) {
                    $this->viewRemoveProduct();
                } elseif ($pilihan == 'x') {
                    echo "Sampai Jumpa Lagi" . PHP_EOL;
                    break;
                } else {
                    echo "Pilihan Tidak Diketahui" . PHP_EOL;
                }
            }
        }

        public function viewAddProduct()
        {
            echo "Tambah Product" . PHP_EOL;
            $product = InputHelper::input("Product (x untuk batal)");
            if ($product == 'x') {
                echo "Batal Menambah Product" . PHP_EOL;
            } else {
                $this->productService->addProduct($product);
            }
        }

        public function viewRemoveProduct()
        {
            echo "Hapus Product" . PHP_EOL;
            $product = InputHelper::input("Pilihan (x untuk batal)");
            if ($product == 'x') {
                echo "Batal Menghapus Product" . PHP_EOL;
            } else {
                $this->productService->removeProduct($product);
            }
        }
    }
}

<?php

namespace Repository {

    use Entity\Product;

    interface ProductRepository
    {
        public function findAll(): array;
        public function save(Product $product): void;
        public function remove(int $number): bool;
    }

    class ProductRepositoryImpl implements ProductRepository
    {
        // private array $product = array();

        // testing
        public array $product = array();

        public function findAll(): array
        {
            return $this->product;
        }

        public function save(Product $product): void
        {
            $number = sizeof($this->product) + 1;
            $this->product[$number] = $product;
        }

        public function remove(int $number): bool
        {
            if ($number > sizeof($this->product)) return false;

            for ($i = $number; $i < sizeof($this->product); $i++) {
                $this->product[$i] = $this->product[$i + 1];
            }
            unset($this->product[sizeof($this->product)]);
            return true;
        }
    }
}

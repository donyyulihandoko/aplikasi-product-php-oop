<?php

namespace Entity {

    class Product
    {
        private int $id;
        private string $product;

        public function __construct(string $product = "")
        {
            $this->product = $product;
        }

        public function getId(): int
        {
            return $this->id;
        }

        public function setId(int $id): void
        {
            $this->id = $id;
        }

        public function getProduct(): string
        {
            return $this->product;
        }

        public function setProduct(string $product): void
        {
            $this->product = $product;
        }
    }
}

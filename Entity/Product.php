<?php

namespace Entity {

    class Product
    {

        private string $product;

        public function __construct(string $product)
        {
            $this->product = $product;
        }

        public function getProduct()
        {
            return $this->product;
        }

        public function setProduct($product)
        {
            $this->product = $product;
        }
    }
}

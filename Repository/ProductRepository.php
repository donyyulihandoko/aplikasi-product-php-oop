<?php

namespace Repository {

    use Entity\Product;
    use PDO;

    interface ProductRepository
    {
        public function findAll(): array;
        public function save(Product $product): void;
        public function remove(int $number): bool;
    }

    class ProductRepositoryImpl implements ProductRepository
    {

        public array $product = array();

        private \PDO $connection;

        public function __construct(\PDO $connection)
        {
            $this->connection = $connection;
        }

        public function findAll(): array
        {
            $sql = "SELECT * FROM product";
            $statement = $this->connection->query($sql);
            $statement->execute();
            $result = [];

            foreach ($statement as $row) {
                $product = new Product();
                $product->setId($row['id']);
                $product->setProduct($row['name']);

                $result[] = $product;
            }
            return $result;
        }

        public function save(Product $product): void
        {
            $sql = "INSERT INTO product(name) VALUES (?)";
            $statement = $this->connection->prepare($sql);
            $statement->execute([$product->getProduct()]);
        }

        public function remove(int $number): bool
        {
            // get id
            $sql = "SELECT id FROM product WHERE id = ?";
            $statement = $this->connection->prepare($sql);
            $statement->execute([$number]);

            if ($statement->fetch()) {
                $sql = "DELETE FROM product WHERE id = ?";
                $statement = $this->connection->prepare($sql);
                $statement->execute([$number]);

                return true;
            } else {
                return false;
            }
        }
    }
}

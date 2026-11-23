
<?php

require_once __DIR__ . '/../Core/Database.php';

class Category
{
    private $db;

    public function __construct()
    {
        $database = new Database();

        $this->db = $database->connect();
    }

    // Get all categories
    public function getAllCategories()
    {
        $sql = "SELECT *
                FROM categories
                ORDER BY category_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Get category by ID
    public function getCategoryById($id)
    {
        $sql = "SELECT *
                FROM categories
                WHERE category_id = :category_id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':category_id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // Create a new category
    public function createCategory($data)
    {
        $sql = "INSERT INTO categories (
                    category_name,
                    description
                )
                VALUES (
                    :category_name,
                    :description
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':category_name' => $data['category_name'],
            ':description' => $data['description'] ?: null
        ]);
    }


    // Update category
    public function updateCategory($id, $data)
    {
        $sql = "UPDATE categories
                SET
                    category_name = :category_name,
                    description = :description
                WHERE category_id = :category_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':category_name' => $data['category_name'],
            ':description' => $data['description'] ?: null,
            ':category_id' => $id
        ]);
    }


    // Delete category
    public function deleteCategory($id)
    {
        $sql = "DELETE FROM categories
                WHERE category_id = :category_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':category_id' => $id
        ]);
    }
}

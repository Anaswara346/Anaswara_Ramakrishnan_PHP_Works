
<?php

require_once __DIR__ . '/../Models/Category.php';

class CategoryController
{
    // Display all categories
    public function index()
    {
        $categoryModel = new Category();

        $categories = $categoryModel->getAllCategories();

        $pageTitle = "Manage Categories";

        require_once __DIR__ . '/../Views/categories/index.php';
    }


    // Display create category form
    public function create()
    {
        $pageTitle = "Create Category";

        require_once __DIR__ . '/../Views/categories/create.php';
    }


    // Store new category
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $data = [
            'category_name' => trim($_POST['category_name'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];

        // Validate category name
        if ($data['category_name'] === '') {

            $_SESSION['error'] = "Category name is required.";

            header('Location: /categories/create');
            exit;
        }

        $categoryModel = new Category();

        try {

            $categoryModel->createCategory($data);

            $_SESSION['success'] = "Category created successfully.";

            header('Location: /categories');
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === '23505') {
                $_SESSION['error'] = "This category already exists.";
            } else {
                $_SESSION['error'] = "Unable to create category.";
            }

            header('Location: /categories/create');
            exit;
        }
    }


    // Display edit category form
    public function edit($id)
    {
        $categoryModel = new Category();

        $category = $categoryModel->getCategoryById($id);

        if (!$category) {
            http_response_code(404);
            exit('Category not found.');
        }

        $pageTitle = "Edit Category";

        require_once __DIR__ . '/../Views/categories/edit.php';
    }


    // Update category
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $data = [
            'category_name' => trim($_POST['category_name'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];

        if ($data['category_name'] === '') {

            $_SESSION['error'] = "Category name is required.";

            header("Location: /categories/$id/edit");
            exit;
        }

        $categoryModel = new Category();

        try {

            $categoryModel->updateCategory($id, $data);

            $_SESSION['success'] = "Category updated successfully.";

            header('Location: /categories');
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === '23505') {
                $_SESSION['error'] = "This category already exists.";
            } else {
                $_SESSION['error'] = "Unable to update category.";
            }

            header("Location: /categories/$id/edit");
            exit;
        }
    }


    // Delete category
    public function delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $categoryModel = new Category();

        try {

            $categoryModel->deleteCategory($id);

            $_SESSION['success'] = "Category deleted successfully.";

        } catch (PDOException $e) {

            if ($e->getCode() === '23503') {
                $_SESSION['error'] =
                    "This category cannot be deleted because events are assigned to it.";
            } else {
                $_SESSION['error'] = "Unable to delete category.";
            }
        }

        header('Location: /categories');
        exit;
    }
}

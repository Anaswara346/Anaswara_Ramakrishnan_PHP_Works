
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div>
        <h1>Add Category</h1>
        <p>Create a new category for organizing events.</p>
    </div>

    <a href="/categories" class="btn btn-secondary">
        Back to Categories
    </a>
</div>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="content-card">

    <form action="/categories/store" method="POST">

        <div class="form-group">
            <label for="category_name">Category Name</label>

            <input
                type="text"
                id="category_name"
                name="category_name"
                placeholder="Enter category name"
                maxlength="100"
                required
            >
        </div>

        <div class="form-group">
            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                rows="4"
                placeholder="Enter category description"
            ></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Save Category
            </button>

            <a href="/categories" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

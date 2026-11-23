
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div>
        <h1>Manage Categories</h1>
        <p>View and manage event categories.</p>
    </div>

    <a href="/categories/create" class="btn btn-primary">
        + Add Category
    </a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="content-card">

    <?php if (!empty($categories)): ?>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($categories as $index => $category): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($category['category_name']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($category['description'] ?? '-') ?>
                            </td>

                            <td>
                                <?= !empty($category['created_at'])
                                    ? date('d M Y', strtotime($category['created_at']))
                                    : '-' ?>
                            </td>

                            <td>
                                <div class="table-actions">

                                    <a
                                        href="/categories/edit?id=<?= (int) $category['category_id'] ?>"
                                        class="btn btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="/categories/delete?id=<?= (int) $category['category_id'] ?>"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this category?');"
                                    >
                                        <button type="submit" class="btn btn-delete">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php else: ?>

        <div class="empty-state">
            <h3>No Categories Found</h3>
            <p>You haven't created any event categories yet.</p>

            <a href="/categories/create" class="btn btn-primary">
                Create Your First Category
            </a>
        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>


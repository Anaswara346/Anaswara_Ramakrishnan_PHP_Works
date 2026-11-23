<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="form-section">

    <h1>Edit Event</h1>

    <p>Update the event details below.</p>

    <?php if (isset($_SESSION['error'])): ?>

        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <form action="/events/update?id=<?= (int) $event['event_id'] ?>" method="POST">

        <div class="form-group">
            <label>Event Name</label>
            <input
                type="text"
                name="event_name"
                value="<?= htmlspecialchars($event['event_name']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description"><?= htmlspecialchars($event['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Event Date</label>
            <input
                type="date"
                name="event_date"
                value="<?= htmlspecialchars($event['event_date']) ?>"
                required
            >
        </div>

        <div class="form-group">

            <label for="category_id">Event Category</label>

            <select
                name="category_id"
                id="category_id"
                required
            >

                <option value="">Select a category</option>

                <?php foreach ($categories as $category): ?>

                    <option
                        value="<?= (int) $category['category_id'] ?>"
                        <?= (
                            isset($event['category_id']) &&
                            $event['category_id'] == $category['category_id']
                        ) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($category['category_name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">
            <label>Start Time</label>
            <input
                type="time"
                name="start_time"
                value="<?= htmlspecialchars(substr($event['start_time'], 0, 5)) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>End Time</label>
            <input
                type="time"
                name="end_time"
                value="<?= htmlspecialchars($event['end_time'] ? substr($event['end_time'], 0, 5) : '') ?>"
            >
        </div>

        <div class="form-group">
            <label>Venue</label>
            <input
                type="text"
                name="venue"
                value="<?= htmlspecialchars($event['venue']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Seat Capacity</label>
            <input
                type="number"
                name="capacity"
                min="1"
                value="<?= htmlspecialchars((string) $event['capacity']) ?>"
                required
            >
        </div>

        <button type="submit" class="btn">Update Event</button>

        <a href="/events" class="cancel-link">Cancel</a>

    </form>

</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
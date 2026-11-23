
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="form-section">
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error'])?>
        </div>
        <?php unset($_SESSION['error']);?>
    <?php endif; ?>
    
    <h1>Create New Event</h1>

    <p>Enter the details to organize a new event.</p>

    <form action="/events/store" method="POST">

        <div class="form-group">
            <label>Event Name</label>
            <input
                type="text"
                name="event_name"
                placeholder="Enter event name"
                required
            >
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea
                name="description"
                placeholder="Enter event description"
            ></textarea>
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
                    <option value="<?= (int) $category['category_id'] ?>">
                        <?= htmlspecialchars($category['category_name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>
        <div class="form-group">
            <label>Event Date</label>
            <input type="date" name="event_date" required>
        </div>

        <div class="form-group">
            <label>Start Time</label>
            <input type="time" name="start_time" required>
        </div>

        <div class="form-group">
            <label>End Time</label>
            <input type="time" name="end_time">
        </div>

        <div class="form-group">
            <label>Venue</label>
            <input
                type="text"
                name="venue"
                placeholder="Enter event venue"
                required
            >
        </div>

        <div class="form-group">
            <label>Seat Capacity</label>
            <input
                type="number"
                name="capacity"
                min="1"
                placeholder="Enter maximum seats"
                required
            >
        </div>

        <button type="submit" class="btn">
            Create Event
        </button>

    </form>

</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

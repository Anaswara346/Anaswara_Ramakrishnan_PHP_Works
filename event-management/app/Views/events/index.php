
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="events-section">

    <!-- Page heading -->
    <div class="events-page-header">

        <div>
            <!-- <span class="page-eyebrow">Evora</span> -->
            <h1>Discover Events</h1>
            <p>Explore upcoming events and find something worth attending.</p>
        </div>

        <div class="events-count">
            <strong><?= count($events) ?></strong>
            <span>Available Events</span>
        </div>

    </div>


    <!-- Success message -->
    <?php if (isset($_SESSION['success'])): ?>

        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>


    <!-- Error message -->
    <?php if (isset($_SESSION['error'])): ?>

        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>


    <!-- Event Search and Filters -->
    <div class="event-filters">

        <form action="/events" method="GET" class="event-filter-form">

            <!-- Search by event name -->
            <div class="filter-group search-group">

                <label for="search">Search Events</label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    placeholder="Search event name..."
                    value="<?= htmlspecialchars($filters['search'] ?? '') ?>"
                >

            </div>


            <!-- Filter by date -->
            <div class="filter-group">

                <label for="event_date">Event Date</label>

                <input
                    type="date"
                    id="event_date"
                    name="event_date"
                    value="<?= htmlspecialchars($filters['event_date'] ?? '') ?>"
                >

            </div>


            <!-- Filter by availability -->
            <div class="filter-group">

                <label for="availability">Availability</label>

                <select name="availability" id="availability">

                    <option value="">All Events</option>

                    <option
                        value="available"
                        <?= ($filters['availability'] ?? '') === 'available' ? 'selected' : '' ?>
                    >
                        Seats Available
                    </option>

                    <option
                        value="full"
                        <?= ($filters['availability'] ?? '') === 'full' ? 'selected' : '' ?>
                    >
                        Fully Booked
                    </option>

                </select>

            </div>
            <div class="filter-group">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id">
                    <option value="All categories"></option>

                    <?php foreach ($categories as $category): ?>

                        <option value="<?= (int) $category['category_id'] ?>"
                        <?= (
                            isset($filters['category_id']) &&
                            $filters['category_id'] == $category['category_id']
                        ) ? 'selected' : '' ?> >
                        <?= htmlspecialchars($category['category_name']) ?>    
                    </option>

                    <?php endforeach; ?>
                </select>

            </div>

            <!-- Sort events -->
            <div class="filter-group">

                <label for="sort">Sort By</label>

                <select name="sort" id="sort">

                    <option
                        value="upcoming"
                        <?= ($filters['sort'] ?? 'upcoming') === 'upcoming' ? 'selected' : '' ?>
                    >
                        Upcoming First
                    </option>

                    <option
                        value="latest"
                        <?= ($filters['sort'] ?? '') === 'latest' ? 'selected' : '' ?>
                    >
                        Latest Date
                    </option>

                    <option
                        value="name"
                        <?= ($filters['sort'] ?? '') === 'name' ? 'selected' : '' ?>
                    >
                        Event Name
                    </option>

                </select>

            </div>


            <!-- Buttons -->
            <div class="filter-actions">

                <button type="submit" class="btn btn-filter">
                    Search
                </button>

                <a href="/events" class="btn btn-reset">
                    Reset
                </a>

            </div>

        </form>

    </div>

    <!-- Events listing -->
    <?php if (empty($events)): ?>

        <div class="events-empty-state">

            <div class="empty-icon">◷</div>

            <h3>No Matching Events Found</h3>

            <p>
                We couldn't find any events matching your search
                or selected filters. Try changing your filters.
            </p>

            <a href="/events" class="btn">
                Clear Filters
            </a>

            <?php if (
                isset($_SESSION['user_id']) &&
                $_SESSION['user_role'] === 'admin'
            ): ?>

                <a href="/events/create" class="btn">
                    Create Your First Event
                </a>

            <?php endif; ?>

        </div>

    <?php else: ?>

        <div class="events-grid">

            <?php foreach ($events as $event): ?>

                <article class="event-card">

                    <!-- Event card top -->
                    <!-- <div class="event-card-top">

                        <span class="event-category">
                            EVENT
                        </span>

                        <span class="event-status status-upcoming">
                            Upcoming
                        </span>

                    </div> -->
                    <?php 
                        $eventDate = $event['event_date'];
                        $today = date('Y-m-d');

                        if ($event['status'] === 'cancelled'){
                            $displayStatus = 'Cancelled';
                            $statusClass = 'status-cancelled';
                        } elseif ($event['status'] === 'completed' || $eventDate < $today) {
                            $displayStatus = 'Completed';
                            $statusClass = 'status-cancelled';
                        } elseif ($eventDate === $today) {
                            $displayStatus = 'Today';
                            $statusClass = 'status-today';
                        } else {
                            $displayStatus = 'Upcoming';
                            $statusClass = 'status-upcoming';
                        }
                    ?>
                    <div class="event-card-top">
                        <span class="event-category">EVENT</span>
                        <span class="event-status <?= $statusClass ?>" >
                            <?= htmlspecialchars($displayStatus) ?>
                        </span>
                    </div>

                    <!-- Event information -->
                    <div class="event-card-body">

                        <h3>
                            <?= htmlspecialchars($event['event_name']) ?>
                        </h3>

                        <?php if(!empty($event['category_name'])): ?>
                            <span class="event-category">
                                <?= htmlspecialchars($event['category_name']) ?>
                            </span>
                        <?php endif; ?>

                        <div class="event-description">
                            <?= !empty($event['description'])
                                ? htmlspecialchars($event['description'])
                                : 'Join us for this upcoming event.' ?>
                        </div>


                        <div class="event-information">

                            <div class="event-info-item">

                                <span class="event-info-icon">▦</span>

                                <div>
                                    <small>Event Date</small>

                                    <strong>
                                        <?= date(
                                            'd M Y',
                                            strtotime($event['event_date'])
                                        ) ?>
                                    </strong>
                                </div>

                            </div>


                            <div class="event-info-item">

                                <span class="event-info-icon">◷</span>

                                <div>
                                    <small>Start Time</small>

                                    <strong>
                                        <?= !empty($event['start_time'])
                                            ? date(
                                                'h:i A',
                                                strtotime($event['start_time'])
                                            )
                                            : 'Not specified' ?>
                                    </strong>
                                </div>

                            </div>


                            <div class="event-info-item">

                                <span class="event-info-icon">⌖</span>

                                <div>
                                    <small>Venue</small>

                                    <strong>
                                        <?= htmlspecialchars($event['venue']) ?>
                                    </strong>
                                </div>

                            </div>


                            <div class="event-info-item">

                                <span class="event-info-icon">♙</span>

                                <div>
                                    <small>Available Seats</small>

                                    <strong>
                                        <?= (int) $event['available_seats'] ?> /
                                        <?= (int) $event['capacity'] ?> Seats
                                    </strong>
                                </div>

                            </div>

                        </div>

                        <div class="seat-availability">
                            <div class="seat-availability-header">
                                <span>Seat Availability</span>

                                <strong>
                                    <?= (int) $event['registered_count'] ?> Registered
                                </strong>
                            </div>
                            <div class="seat-progress">
                                <div class="seat-progress-fill"
                                    style="width: <?= min(
                                        100,
                                        ($event['capacity'] > 0
                                        ? ($event['registered_count'] / 
                                        $event['capacity']) * 100
                                                : 0)

                                    ) ?>%;">

                                </div>
                            </div>
                            <small>
                                <?= (int) $event['available_seats'] ?> seats remaining
                            </small>

                        </div>

                    </div>


                    <!-- Event card actions -->
                    <div class="event-card-footer">

                        <?php if (
                            isset($_SESSION['user_id']) &&
                            $_SESSION['user_role'] === 'admin'
                        ): ?>

                            <a
                                href="/events/edit?id=<?= (int) $event['event_id'] ?>"
                                class="btn btn-edit"
                            >
                                Edit Event
                            </a>

                            <form
                                action="/events/delete?id=<?= (int) $event['event_id'] ?>"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this event?');"
                            >
                                <button type="submit" class="btn btn-delete">
                                    Delete
                                </button>
                            </form>

                        <?php elseif (
                            $displayStatus !== 'Upcoming' &&
                            $displayStatus !== 'Today'
                        ): ?>

                            <button type="button" class="btn btn-unavailable" disabled>
                                Registration Unavailable
                            </button>

                        <?php elseif ((int) $event['available_seats'] <= 0): ?>

                            <button type="button" class="btn btn-full" disabled>
                                Event Full
                            </button>

                        <?php elseif (
                            isset($_SESSION['user_id']) &&
                            $_SESSION['user_role'] === 'participant'
                        ): ?>

                            <form
                                action="/events/register?id=<?= (int) $event['event_id'] ?>"
                                method="POST"
                            >
                                <button type="submit" class="btn btn-register">
                                    Register for Event
                                </button>
                            </form>

                        <?php else: ?>

                            <a
                                href="/login?redirect=<?= urlencode('/events') ?>"
                                class="btn btn-register"
                            >
                                Login to Register
                            </a>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

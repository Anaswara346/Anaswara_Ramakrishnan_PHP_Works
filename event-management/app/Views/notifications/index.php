
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
$totalNotifications = $totalCount;
$unreadNotifications = $unreadCount;
?>

<section class="notifications-page">

    <!-- Page Header -->
    <div class="notification-header">

        <div>
            <span class="page-eyebrow">GATHERLY / ACTIVITY</span>
            <h1>Notifications</h1>
            <p>Stay informed about registrations and event updates.</p>
        </div>

        <div class="notification-header-stats">
            <div class="notification-stat">
                <span>Total notifications</span>
                <strong><?= $totalNotifications ?></strong>
            </div>

            <div class="notification-stat unread-stat">
                <span>Unread</span>
                <strong><?= $unreadNotifications ?></strong>
            </div>
        </div>

    </div>

    <!-- Notification Content -->
    <div class="notification-panel">

        <div class="notification-panel-header">
            <div>
                <h2>Your activity</h2>
                <p>Recent updates and announcements</p>
            </div>

            <span class="notification-count">
                <?= $unreadNotifications ?> unread
            </span>
        </div>
        <!-- Filter Tabs -->
        <div class="notification-toolbar">

            <div class="notification-filters">

                <a href="/notifications?filter=all"
                class="notification-filter <?= $filter === 'all' ? 'active' : '' ?>">
                    All
                    <span><?= $totalNotifications ?></span>
                </a>

                <a href="/notifications?filter=unread"
                class="notification-filter <?= $filter === 'unread' ? 'active' : '' ?>">
                    Unread
                    <span><?= $unreadNotifications ?></span>
                </a>

                <a href="/notifications?filter=read"
                class="notification-filter <?= $filter === 'read' ? 'active' : '' ?>">
                    Read
                </a>

            </div>

            <?php if ($unreadNotifications > 0): ?>

                <form action="/notifications/read-all" method="POST">
                    <button type="submit" class="mark-all-read-btn">
                        <i class="fa-solid fa-check-double"></i>
                        Mark all as read
                    </button>
                </form>

            <?php endif; ?>

        </div>

        <div class="notification-list">

            <?php if (empty($notifications)): ?>

                <div class="empty-notifications">

                    <div class="empty-notification-icon">
                        <i class="fa-regular fa-bell-slash"></i>
                    </div>

                    <h3>You're all caught up!</h3>

                    <p>
                        You don't have any notifications right now.
                        New updates will appear here.
                    </p>

                    <a href="/events" class="browse-events-btn">
                        Browse events
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            <?php else: ?>

                <?php foreach ($notifications as $notification): ?>

                    <?php
                    $isUnread = !$notification['is_read'];

                    $type = $notification['notification_type'] ?? '';

                    $icon = match ($type) {
                        'registration' => 'fa-user-plus',
                        'confirmation' => 'fa-calendar-check',
                        'cancellation' => 'fa-calendar-xmark',
                        'event_update' => 'fa-calendar-pen',
                        default => 'fa-bell'
                    };

                    $iconClass = match ($type) {
                        'registration' => 'registration-icon',
                        'confirmation' => 'confirmation-icon',
                        'cancellation' => 'cancellation-icon',
                        'event_update' => 'update-icon',
                        default => 'default-icon'
                    };
                    ?>

                    <div class="notification-item <?= $isUnread ? 'unread' : '' ?>">

                        <div class="notification-icon <?= $iconClass ?>">
                            <i class="fa-solid <?= $icon ?>"></i>
                        </div>

                        <div class="notification-content">

                            <div class="notification-title-row">

                                <h3>
                                    <?= htmlspecialchars($notification['title']) ?>
                                </h3>

                                <?php if ($isUnread): ?>
                                    <span class="unread-label">NEW</span>
                                <?php endif; ?>

                            </div>

                            <p>
                                <?= htmlspecialchars($notification['message']) ?>
                            </p>

                            <?php if (!empty($notification['event_name'])): ?>
                                <div class="notification-event">
                                    <i class="fa-regular fa-calendar"></i>
                                    <?= htmlspecialchars($notification['event_name']) ?>
                                </div>
                            <?php endif; ?>

                            <time>
                                <i class="fa-regular fa-clock"></i>
                                <?= date(
                                    'd M Y, h:i A',
                                    strtotime($notification['created_at'])
                                ) ?>
                            </time>

                        </div>

                        <div class="notification-actions">

                            <?php if ($isUnread): ?>

                                <form action="/notifications/read" method="POST">

                                    <input
                                        type="hidden"
                                        name="notification_id"
                                        value="<?= (int) $notification['notification_id'] ?>"
                                    >

                                    <button type="submit" class="mark-read-btn">
                                        Mark as read
                                    </button>

                                </form>

                            <?php else: ?>

                                <span class="read-label">
                                    <i class="fa-solid fa-check"></i>
                                    Read
                                </span>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>


<?php

$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = $isLoggedIn && $_SESSION['user_role'] === 'admin';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle ?? 'Event Management System') ?></title>

        <script src="https://cdn.tailwindcss.com"></script>

        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            forest: {
                                900: '#173D32',
                                800: '#285344',
                                700: '#285B46',
                                100: '#E8F0E9'
                            },
                            ivory: '#F7F5EF',
                            sage: '#DCE9DF',
                            terracotta: '#C77B61'
                        },
                        fontFamily: {
                            sans: ['Inter', 'sans-serif']
                        },
                        boxShadow: {
                            soft: '0 4px 20px rgba(23, 61, 50, 0.06)'
                        }
                    }
                }
            }
        </script>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="<?= $isAdmin ? 'admin-layout' : 'public-layout' ?>">

    <header class="main-header">

        <div class="header-container">

            <a href="/" class="brand">
                <span class="brand-icon">E</span>
                <span>EVORA</span>
            </a>

            
        <?php if (!$isAdmin): ?>

            <nav class="public-nav">

                <?php if ($isLoggedIn): ?>

                    <a href="/dashboard">Dashboard</a>
                    <a href="/events">Events</a>
                    <a href="/profile">My Profile</a>

                    <form action="/logout" method="POST" class="logout-form">
                        <button type="submit" class="logout-btn">
                            Logout
                        </button>
                    </form>

                <?php else: ?>

                    <a href="/">Home</a>
                    <!-- <a href="/events">Events</a> -->
                    <a href="/login">Login</a>
                    <a href="/register" class="nav-register">Get Started</a>

                <?php endif; ?>

            </nav>

        <?php endif; ?>


        </div>

    </header>

    <?php if ($isAdmin): ?>

        <div class="admin-shell">

            <aside class="admin-sidebar">

                <div class="sidebar-heading">
                    <span>WORKSPACE</span>
                </div>

                <nav class="sidebar-nav">

                    <a href="/admin/dashboard">
                        <span class="nav-icon">▦</span>
                        Dashboard
                    </a>

                    <a href="/events">
                        <span class="nav-icon">◷</span>
                        All Events
                    </a>

                    <a href="/events/create">
                        <span class="nav-icon">+</span>
                        Create Event
                    </a>

                    <a href="/admin/registrations">
                        <span class="nav-icon">▤</span>
                        Registrations
                    </a>

                    <a href="/admin/event-statistics">
                        <span class="nav-icon">▥</span>
                        Event Statistics
                    </a>

                    <a href="/profile">
                        <span class="nav-icon">◉</span>
                        My Profile
                    </a>

                </nav>

                <div class="sidebar-bottom">

                    <div class="sidebar-user">
                        <div class="user-avatar">
                            <?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?>
                        </div>

                        <div>
                            <strong>
                                <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?>
                            </strong>
                            <small>Administrator</small>
                        </div>
                    </div>

                    <form action="/logout" method="POST">
                        <button type="submit" class="sidebar-logout">
                            Logout
                        </button>
                    </form>

                </div>

            </aside>

            <main class="main-content">

    <?php else: ?>

        <main class="container main-content">

    <?php endif; ?>

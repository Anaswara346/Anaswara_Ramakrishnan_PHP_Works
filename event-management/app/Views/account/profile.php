
<?php
require_once __DIR__ . '/../layouts/header.php';

$name = $user['name'] ?? '';
$email = $user['email'] ?? '';
$role = $user['role'] ?? 'participant';

$initials = '';
$nameParts = preg_split('/\s+/', trim($name));

foreach (array_slice($nameParts, 0, 2) as $part) {
    if ($part !== '') {
        $initials .= strtoupper(substr($part, 0, 1));
    }
}

$emailVerified = !empty($user['email_verified_at']);
?>

<section class="account-page">

    <div class="page-heading">
        <span class="page-eyebrow">EVORA ACCOUNT</span>
        <h2>Account settings</h2>
        <p>Manage your personal information and account security.</p>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Profile Navigation -->
    <div class="account-tabs">
        <button type="button" class="account-tab active" data-tab="profile">
            My Profile
        </button>

        <button type="button" class="account-tab" data-tab="password">
            Change Password
        </button>
    </div>

    <!-- My Profile -->
    <div class="account-tab-content active" id="profile">

        <section class="account-panel">

            <div class="account-panel-heading">
                <span class="page-eyebrow">PERSONAL DETAILS</span>
                <h3>My profile</h3>
                <p>Manage your personal information and account details.</p>
            </div>

            <div class="profile-summary">
                <div class="profile-avatar">
                    <?= htmlspecialchars($initials ?: 'U', ENT_QUOTES, 'UTF-8') ?>
                </div>

                <div class="profile-summary-info">
                    <h3><?= htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>

                    <!-- <span class="verification-status <?= $emailVerified ? 'verified' : 'unverified' ?>">
                        <span class="status-dot"></span>
                        <?= $emailVerified ? 'Email verified' : 'Email not verified' ?>
                    </span> -->
                </div>
            </div>

            <form action="/profile/update" method="POST">

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">

                <div class="form-group">
                    <label for="profile-name">Full name</label>
                    <input type="text" id="profile-name" name="name"
                        value="<?= htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        maxlength="100" autocomplete="name" required>
                </div>

                <div class="form-group">
                    <label for="profile-email">Email address</label>
                    <input type="email" id="profile-email" name="email"
                        value="<?= htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        maxlength="150" autocomplete="email" required>
                </div>

                <!-- <div class="form-group">
                    <label for="profile-phone">Phone number</label>
                    <input type="tel" id="profile-phone" name="phone"
                        value="<?= htmlspecialchars($user['phone'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        maxlength="20" autocomplete="tel"
                        placeholder="Enter your phone number">
                </div> -->

                <button type="submit" class="btn">Save changes</button>

            </form>

            <div class="account-meta">

                <div class="account-meta-item">
                    <span>Account type</span>
                    <strong><?= htmlspecialchars(ucfirst($role), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong>
                </div>

                <?php if (!empty($user['created_at'])): ?>
                    <div class="account-meta-item">
                        <span>Member since</span>
                        <strong><?= date('d M Y', strtotime($user['created_at'])) ?></strong>
                    </div>
                <?php endif; ?>

                <?php if (!empty($user['last_login'])): ?>
                    <div class="account-meta-item">
                        <span>Last login</span>
                        <strong><?= date('d M Y, h:i A', strtotime($user['last_login'])) ?></strong>
                    </div>
                <?php endif; ?>

            </div>

        </section>
    </div>

    <!-- Change Password -->
    <div class="account-tab-content" id="password">

        <section class="account-panel">

            <div class="account-panel-heading">
                <span class="page-eyebrow">SECURITY</span>
                <h3>Change password</h3>
                <p>Confirm your current password before choosing a new one.</p>
            </div>

            <form action="/profile/change-password" method="POST">

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">

                <div class="form-group">
                    <label for="current-password">Current password</label>
                    <input type="password" id="current-password"
                        name="current_password" autocomplete="current-password" required>
                </div>

                <div class="form-group">
                    <label for="new-password">New password</label>
                    <input type="password" id="new-password"
                        name="new_password" minlength="8" maxlength="1024"
                        autocomplete="new-password" required>
                    <small class="form-hint">Use at least 8 characters.</small>
                </div>

                <div class="form-group">
                    <label for="confirm-password">Confirm new password</label>
                    <input type="password" id="confirm-password"
                        name="confirm_password" minlength="8" maxlength="1024"
                        autocomplete="new-password" required>
                </div>

                <button type="submit" class="btn">Update password</button>

            </form>

        </section>
    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const tabs = document.querySelectorAll('.account-tab');
    const contents = document.querySelectorAll('.account-tab-content');

    tabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            const target = this.dataset.tab;

            tabs.forEach(item => item.classList.remove('active'));
            contents.forEach(item => item.classList.remove('active'));

            this.classList.add('active');
            document.getElementById(target).classList.add('active');

        });

    });

});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

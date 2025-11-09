<?php
// views/profile.php
$pageTitle = 'User Profile';
include __DIR__ . '/partials/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-3 text-center">User Profile</h1>

                <?php if (!empty($errorMessage)): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($errorMessage) ?>
                    </div>
                <?php elseif (!empty($user)): ?>
                    <table class="table table-bordered">
                        <tbody>
                        <tr>
                            <th scope="row">ID</th>
                            <td><?= htmlspecialchars($user['id']) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Username</th>
                            <td><?= htmlspecialchars($user['username']) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Password</th>
                            <td><?= htmlspecialchars($user['password']) ?></td>
                        </tr>
                        </tbody>
                    </table>
                    <a href="register.php" class="btn btn-secondary">Register Another User</a>
                <?php else: ?>
                    <div class="alert alert-warning">
                        No user data to display.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>

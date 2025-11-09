<?php
// views/register.php
$pageTitle = 'Register New User';
include __DIR__ . '/partials/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-3 text-center">Create Account</h1>

                <?php if (!empty($errors['db'])): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($errors['db']) ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="register.php" novalidate>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input
                            type="text"
                            class="form-control <?php if (!empty($errors['username'])) echo 'is-invalid'; ?>"
                            id="username"
                            name="username"
                            value="<?= htmlspecialchars($post['username'] ?? '') ?>"
                        >
                        <?php if (!empty($errors['username'])): ?>
                            <div class="invalid-feedback">
                                <?= htmlspecialchars($errors['username']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control <?php if (!empty($errors['password'])) echo 'is-invalid'; ?>"
                            id="password"
                            name="password"
                        >
                        <?php if (!empty($errors['password'])): ?>
                            <div class="invalid-feedback">
                                <?= htmlspecialchars($errors['password']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>

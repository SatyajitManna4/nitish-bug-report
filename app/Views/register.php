<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <link rel="stylesheet" href="<?= base_url('css/auth.css') ?>">
</head>
<body>
    <div class="auth-card">
        <h2>Register</h2>

        <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>



        <!-- <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?> -->

        <form action="<?= site_url('store/') ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="users_name" value="<?= old('users_name') ?>" required placeholder="Name">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input 
                    type="email" 
                    name="users_email" 
                    value="<?= old('users_email') ?>"
                    pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                    title="Please enter a valid email with a domain extension (e.g., .com)"
                    required 
                    placeholder="xyz@gmail.com"
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="users_password" required placeholder="Password">
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="users_role" required>
                    <option value="">Select role</option>
                    <option value="reporter">Reporter</option>
                    <option value="developer">Developer</option>
                    <option value="lead">Lead</option>
                </select>
            </div>

            <button type="submit">Register</button>
            <a class="auth-link" href="<?= site_url('login_page/') ?>">Login</a>
        </form>
    </div>
</body>
</html>

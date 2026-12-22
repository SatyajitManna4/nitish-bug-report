<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="<?= base_url('css/auth.css') ?>">
</head>
<body>
    <div class="auth-card">
        <h2>Login</h2>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form action="<?= site_url('login/') ?>" method="post">
            <?= csrf_field() ?>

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

            <button type="submit">Login</button>
            <a class="auth-link" href="<?= site_url('goToRegister/') ?>">Register</a>
        </form>
    </div>
</body>
</html>

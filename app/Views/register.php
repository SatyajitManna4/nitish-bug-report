<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <link rel="stylesheet" href="<?= base_url('css/auth.css') ?>">
    <style>
        .alert {
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            font-size: 14px;
            line-height: 1.4;
            word-break: break-word;
            box-sizing: border-box;
            width: 100%;
        }

        .alert ul {
            margin: 0;
            padding-left: 18px;
            flex: 1;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .close-btn {
            cursor: pointer;
            font-weight: bold;
            font-size: 20px;
            line-height: 1;
            flex-shrink: 0;
        }

        @media (max-width: 480px) {
            .alert {
                padding: 10px 12px;
                font-size: 13px;
            }
            .close-btn {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2>Register</h2>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <span><?= esc(session()->getFlashdata('success')) ?></span>
                <span class="close-btn" onclick="this.parentElement.remove()">&times;</span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <span><?= esc(session()->getFlashdata('error')) ?></span>
                <span class="close-btn" onclick="this.parentElement.remove()">&times;</span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <span class="close-btn" onclick="this.parentElement.remove()">&times;</span>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('store/') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="users_name" value="<?= esc(old('users_name')) ?>" required placeholder="Name">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="users_email" value="<?= esc(old('users_email')) ?>" pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" title="Please enter a valid email with a domain extension (e.g., .com)" required placeholder="xyz@gmail.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="users_password" required placeholder="Password">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="users_role" required>
                    <option value="">Select role</option>
                    <option value="reporter" <?= old('users_role') === 'reporter' ? 'selected' : '' ?>>Reporter</option>
                    <option value="developer" <?= old('users_role') === 'developer' ? 'selected' : '' ?>>Developer</option>
                    <option value="lead" <?= old('users_role') === 'lead' ? 'selected' : '' ?>>Lead</option>
                </select>
            </div>
            <button type="submit">Register</button>
            <a class="auth-link" href="<?= site_url('login_page/') ?>">Login</a>
        </form>
    </div>
</body>
</html>

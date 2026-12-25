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

        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper input {
            width: 100%;
            padding-right: 40px;
            box-sizing: border-box;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            padding: 0;
            margin: 0;
            width: auto;
            cursor: pointer;
            color: #666;
            display: flex;
            align-items: center;
        }

        .toggle-password:hover {
            color: #333;
            background: none;
        }

        .validation-errors {
            background-color: #fdecea;
            color: #b71c1c;
            border: 1px solid #f5c6cb;
            border-radius: 6px;
            padding: 10px 15px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .validation-errors ul {
            margin: 0;
            padding-left: 18px;
        }
    </style>
</head>

<body>
    <div class="auth-card">
        <h2>RESET PASSWORD</h2>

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

        <form action="<?= site_url('resetpasswordStore/') ?>" method="post">
            <?= csrf_field() ?>

            <?php if (isset($validation)): ?>
                <div class="validation-errors">
                    <?= $validation->listErrors() ?>
                </div>
            <?php endif; ?>

            
            <div class="form-group">
                <label>Password</label>
                <div class="password-wrapper">
                    <input type="password" id="users_password" name="users_password" required placeholder="Password">
                    <button type="button" class="toggle-password" onclick="togglePassword()" aria-label="Show or hide password">
                        <svg id="eye-open" xmlns="http://w3.org" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg id="eye-closed" style="display: none;" xmlns="http://w3.org" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <div class="password-wrapper">
                    <input type="password" id="users_confirmpassword" name="users_confirmpassword" required placeholder="Confirm Password">
                    <button type="button" class="toggle-password" onclick="toggleConfirmPassword()" aria-label="Show or hide password">
                        <svg id="eye-open" xmlns="http://w3.org" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg id="eye-closed" style="display: none;" xmlns="http://w3.org" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
            </div>
            <button type="submit">reset</button>
            <a class="auth-link" href="<?= site_url('login_page/') ?>">Login</a>
        </form>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('users_password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeOpen.style.display = 'none';
                eyeClosed.style.display = 'block';
            } else {
                passwordInput.type = 'password';
                eyeOpen.style.display = 'block';
                eyeClosed.style.display = 'none';
            }
        }

        function toggleConfirmPassword() {
            const passwordInput = document.getElementById('users_confirmpassword');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeOpen.style.display = 'none';
                eyeClosed.style.display = 'block';
            } else {
                passwordInput.type = 'password';
                eyeOpen.style.display = 'block';
                eyeClosed.style.display = 'none';
            }
        }
    </script>
</body>

</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
</head>
<body>
    <form action="<?=site_url('login/')?>" method="post">
        <?=csrf_field() ?>
        <label>email:</label>
        <br><br>
        <input type="email" name="users_email" required placeholder="xyz@gmail.com">
        <br><br>
        <label>password</label>
        <br><br>
        <input type="text" name="users_password" required placeholder="password">
        <br><br>
        <button type="submit">Login</button>
        <br>
        <a href="<?=site_url('goToRegister/') ?>">register</a>
    </form>
</body>
</html>
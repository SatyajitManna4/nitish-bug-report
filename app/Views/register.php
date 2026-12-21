<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
</head>
<body>
        <?php if (session()->getFlashdata('success')): ?>
        <p style="color: green;"><?= esc(session()->getFlashdata('success')) ?></p>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <p style="color: red;"><?= esc(session()->getFlashdata('error')) ?></p>
        <?php endif; ?>


    <form action="<?=site_url('store/')?>" method="post">
        <?=csrf_field() ?>
        <label>NAME</label>
        <br><br>
        <input type="text" name="users_name" required placeholder="name">
        <br><br>
        <label>email:</label>
        <br><br>
        <input type="email" name="users_email" required placeholder="xyz@gmail.com">
        <br><br>
        <label>password</label>
        <br><br>
        <input type="text" name="users_password" required placeholder="password">
        <br><br>
        <label>role</label>
        <br><br>
        <select name="users_role" id="">
            <option value="">select role</option>
            <option value="reporter">reporter</option>
            <option value="developer">developer</option>
            <option value="lead">lead</option>
        </select>
        <br><br>
        <button type="submit">register</button>
        <br>
    </form>
</body>
</html>
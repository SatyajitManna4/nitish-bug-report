<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REOPEN REASON</title>
</head>
<body>
    <h2>REOPEN REASON</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <p style="color: red;"><?= session()->getFlashdata('error') ?></p>
    <?php endif; ?>

    <form action="<?= site_url('lead/reopen_submit/' . $bug['bugs_id']) ?>" method="post">
        <?= csrf_field() ?>
        <label for="bugs_reason">REOPEN</label>
        <br><br>
        <textarea name="bugs_reason" id="bugs_reason" rows="9" cols="30" required></textarea>
        <br><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>

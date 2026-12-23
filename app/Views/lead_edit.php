<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bug Status Page - Lead</title>
    <link rel="stylesheet" href="<?= base_url('css/form_style.css') ?>">
</head>

<body>
    <?php if (session()->getFlashdata('success')): ?>
    <p style="color: green;"><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <p style="color: red;"><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>
    <div class="form-container">
        <h1>Bug Status Page for Lead</h1>
        

        <form action="<?= site_url('lead/update/' . $bug['bugs_id']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="bugs_status">STATUS</label>
                <select name="bugs_status" id="bugs_status" required>
                    <option value="">Select Status</option>
                    <?php if (session()->get('users_role') === 'lead'): ?>
                        <?php if ($bug['bugs_status'] === 'closed'): ?>
                            <option value="reopen">Reopen</option>
                        <?php elseif ($bug['bugs_status'] === 'fixed'): ?>
                            <option value="closed">Closed</option>
                        <?php endif; ?>
                    <?php endif; ?>
                </select>
            </div>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>

</html>
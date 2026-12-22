<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bug Status Claim Page</title>
    <link rel="stylesheet" href="<?= base_url('css/form_style.css') ?>">
</head>

<body>

    
        
    <div class="form-container">
        <h1>Bug Status Claim Page for Developer</h1>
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
                        <li style="color: red;">you have to select given value.</li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('developer/update/' . $bug['bugs_id']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="bugs_status">STATUS</label>
                <select name="bugs_status" id="bugs_status" required>
                    <option value="">Select Status</option>
                    <?php if (session()->get('users_role') === 'developer'): ?>
                        <?php if (in_array($bug['bugs_status'], ['open', 'reopen'], true)): ?>
                            <option value="claimed">Claimed</option>
                        <?php elseif ($bug['bugs_status'] === 'claimed'): ?>
                            <option value="fixed">Fixed</option>
                        <?php endif; ?>
                    <?php endif; ?>
                </select>
            </div>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>

</html>
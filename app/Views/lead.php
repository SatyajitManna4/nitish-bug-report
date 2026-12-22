<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Lead Dashboard</title>
    <link rel="stylesheet" href="<?= base_url('css/dashboard.css') ?>">
</head>

<body>

    <h1>welcome to Lead Dashboard</h1>
    <?php if (session()->getFlashdata('success')): ?>
        <p style="color: green;"><?= esc(session()->getFlashdata('success')) ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <p style="color: red;"><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif; ?>

    <div class="nav">
        <div class="left">
            BUG RECORDS
        </div>
        <div class="right">
            <a href="<?= site_url('logout') ?>">LOGOUT</a>
        </div>
    </div>

    <div class="table">
        <table border="2" cellpadding="9px">
            <tr>
                <th>BUG TITLE</th>
                <th>BUG DESCRIPTION</th>
                <th>SEVERITY</th>
                <th>STATUS</th>
                <th>ACTION</th>
            </tr>

            <?php if (!empty($bugrecords)): ?>
                <?php foreach ($bugrecords as $bug): ?>
                    <tr>
                        <td><?= esc($bug['bugs_title']) ?></td>
                        <td><?= esc($bug['bugs_steps_to_reproduce']) ?></td>
                        <td><?= esc($bug['bugs_severity']) ?></td>
                        <td><?= esc($bug['bugs_status']) ?></td>
                        <td><a href="<?= site_url('lead/edit/' . $bug['bugs_id']) ?>">edit</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9">no bug found</td>
                </tr>
            <?php endif; ?>




        </table>
    </div>


</body>

</html>
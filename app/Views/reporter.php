<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporter Dashboard</title>
    <link rel="stylesheet" href="<?= base_url('css/dashboard.css') ?>">
    <style>
        .alert {
            padding: 10px 15px;
            margin-bottom: 15px;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            margin-left: 15px;
        }
    </style>
</head>
<body>
    <h1>WELCOME TO REPORTER DASHBOARD</h1>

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

    <div class="nav">
        <div class="left">BUG RECORDS</div>
        <div class="right">
            <a href="<?= site_url('resetpassword/') ?>">RESET PASSWORD</a>
            <a href="<?= site_url('new_bug/') ?>">NEW BUG</a>
            <a href="<?= site_url('logout') ?>">LOGOUT</a>
        </div>
    </div>

    <div class="table">
        <table border="2" cellpadding="9px">
            <tr>
                <th>BUGS TITLE</th>
                <th>BUGS DESCRIPTION</th>
                <th>BUGS SEVERITY</th>
                <th>BUGS STATUS</th>
                
            </tr>
            <?php if (!empty($bugrecords)): ?>
                <?php foreach ($bugrecords as $bug): ?>
                    <tr>
                        <td><?= esc($bug['bugs_title']) ?></td>
                        <td><?= esc($bug['bugs_steps_to_reproduce']) ?></td>
                        <td><?= esc($bug['bugs_severity']) ?></td>
                        <td><?= esc($bug['bugs_status']) ?></td>
                        
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No bug found</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>

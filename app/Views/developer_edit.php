<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bug Status Claim Page</title>
    <link rel="stylesheet" href="<?= base_url('css/form_style.css') ?>">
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

    
        
    <div class="form-container">
        <h1>Bug Status Claim Page for Developer</h1>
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
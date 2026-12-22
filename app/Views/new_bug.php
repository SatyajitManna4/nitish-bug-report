<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Bug</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .form-container {
            background: #ffffff;
            width: 100%;
            max-width: 500px;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            text-transform: uppercase;
            font-size: 22px;
            margin-bottom: 20px;
            color: #222;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 6px;
            color: #444;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            background-color: #fff;
        }

        input[type="text"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #007bff;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 8px;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }

        @media (max-width: 480px) {
            body {
                padding: 12px;
                align-items: flex-start;
            }

            .form-container {
                padding: 20px 16px;
            }

            h1 {
                font-size: 19px;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Add New Bug</h1>
        <form action="<?= site_url('add_bug') ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="bugs_title">BUG TITLE</label>
                <input type="text" id="bugs_title" name="bugs_title" placeholder="Enter bug title" required>
            </div>

            <div class="form-group">
                <label for="bugs_steps_to_reproduce">BUG DESCRIPTION</label>
                <textarea id="bugs_steps_to_reproduce" name="bugs_steps_to_reproduce" rows="4" placeholder="Describe the bug and steps to reproduce"></textarea>
            </div>

            <div class="form-group">
                <label for="bugs_severity">SEVERITY</label>
                <select id="bugs_severity" name="bugs_severity" required>
                    <option value="">Select Severity</option>
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                    <option value="critical">Critical</option>
                </select>
            </div>

            <div class="form-group">
                <label for="bugs_status">STATUS</label>
                <select id="bugs_status" name="bugs_status" required>
                    <option value="">Select Status</option>
                    <?php if (session()->get('users_role') === 'reporter'): ?>
                        <option value="open">Open</option>
                    <?php endif; ?>
                    <?php if (session()->get('users_role') === 'developer'): ?>
                        <option value="claimed">Claimed</option>
                        <option value="fixed">Fixed</option>
                    <?php endif; ?>
                    <?php if (session()->get('users_role') === 'lead'): ?>
                        <option value="reopen">Reopen</option>
                        <option value="closed">Closed</option>
                    <?php endif; ?>
                </select>
            </div>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>

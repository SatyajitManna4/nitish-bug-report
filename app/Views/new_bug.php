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
        .error-text {
            color: #d93025;
            font-size: 12px;
            margin-top: 4px;
            display: block;
        }
        .input-error {
            border-color: #d93025 !important;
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
    <div class="form-container">
        <h1>Add New Bug</h1>
        <!-- success and error msg -->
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

        <form id="bugForm" action="<?= site_url('add_bug') ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="bugs_title">BUG TITLE</label>
                <input 
                    type="text" 
                    id="bugs_title" 
                    name="bugs_title" 
                    value="<?= old('bugs_title') ?>"
                    placeholder="Enter bug title" 
                    minlength="4" 
                    required
                >
                <span class="error-text" id="err_bugs_title"></span>
            </div>

            <div class="form-group">
                <label for="bugs_steps_to_reproduce">BUG DESCRIPTION</label>
                <textarea 
                    id="bugs_steps_to_reproduce" 
                    name="bugs_steps_to_reproduce" 
                    rows="4" 
                    placeholder="Describe the bug and steps to reproduce" 
                    minlength="4" 
                    required
                ><?= old('bugs_steps_to_reproduce') ?></textarea>
                <span class="error-text" id="err_bugs_steps_to_reproduce"></span>
            </div>

            <div class="form-group">
                <label for="bugs_severity">SEVERITY</label>
                <select id="bugs_severity" name="bugs_severity" required>
                    <option value="">Select Severity</option>
                    <option value="low" <?= old('bugs_severity') === 'low' ? 'selected' : '' ?>>Low</option>
                    <option value="medium" <?= old('bugs_severity') === 'medium' ? 'selected' : '' ?>>Medium</option>
                    <option value="high" <?= old('bugs_severity') === 'high' ? 'selected' : '' ?>>High</option>
                    <option value="critical" <?= old('bugs_severity') === 'critical' ? 'selected' : '' ?>>Critical</option>
                </select>
                <span class="error-text" id="err_bugs_severity"></span>
            </div>

            <div class="form-group">
                <label for="bugs_status">STATUS</label>
                <select id="bugs_status" name="bugs_status" required>
                    <option value="">Select Status</option>
                    <?php if (session()->get('users_role') === 'reporter'): ?>
                        <option value="open" <?= old('bugs_status') === 'open' ? 'selected' : '' ?>>Open</option>
                    <?php endif; ?>
                    <?php if (session()->get('users_role') === 'developer'): ?>
                        <option value="claimed" <?= old('bugs_status') === 'claimed' ? 'selected' : '' ?>>Claimed</option>
                        <option value="fixed" <?= old('bugs_status') === 'fixed' ? 'selected' : '' ?>>Fixed</option>
                    <?php endif; ?>
                    <?php if (session()->get('users_role') === 'lead'): ?>
                        <option value="reopen" <?= old('bugs_status') === 'reopen' ? 'selected' : '' ?>>Reopen</option>
                        <option value="closed" <?= old('bugs_status') === 'closed' ? 'selected' : '' ?>>Closed</option>
                    <?php endif; ?>
                </select>
                <span class="error-text" id="err_bugs_status"></span>
            </div>

            <button type="submit">Submit</button>
            <!-- <a href="<?=site_url('reporter/') ?>">go back</a> -->
        </form>
    </div>

    <script>
        document.getElementById('bugForm').addEventListener('submit', function(e) {
            let isValid = true;

            const title = document.getElementById('bugs_title');
            const steps = document.getElementById('bugs_steps_to_reproduce');
            const severity = document.getElementById('bugs_severity');
            const status = document.getElementById('bugs_status');

            const allowedSeverity = ['low', 'medium', 'high', 'critical'];
            const allowedStatus = ['open', 'claimed', 'fixed', 'reopen', 'closed'];

            function setError(input, errorId, message) {
                const errSpan = document.getElementById(errorId);
                if (message) {
                    errSpan.textContent = message;
                    input.classList.add('input-error');
                    isValid = false;
                } else {
                    errSpan.textContent = '';
                    input.classList.remove('input-error');
                }
            }

            // 1. Validate Title (required & min_length 4 without empty spaces)
            const titleVal = title.value.trim();
            if (titleVal === '') {
                setError(title, 'err_bugs_title', 'Bug title is required.');
            } else if (titleVal.length < 4) {
                setError(title, 'err_bugs_title', 'Bug title must be at least 4 characters long.');
            } else {
                setError(title, 'err_bugs_title', '');
            }

            // 2. Validate Description / Steps (required & min_length 4 without empty spaces)
            const stepsVal = steps.value.trim();
            if (stepsVal === '') {
                setError(steps, 'err_bugs_steps_to_reproduce', 'Bug description is required.');
            } else if (stepsVal.length < 4) {
                setError(steps, 'err_bugs_steps_to_reproduce', 'Bug description must be at least 4 characters long.');
            } else {
                setError(steps, 'err_bugs_steps_to_reproduce', '');
            }

            // 3. Validate Severity (required & in_list)
            if (!allowedSeverity.includes(severity.value)) {
                setError(severity, 'err_bugs_severity', 'Please select a valid severity.');
            } else {
                setError(severity, 'err_bugs_severity', '');
            }

            // 4. Validate Status (required & in_list)
            if (!allowedStatus.includes(status.value)) {
                setError(status, 'err_bugs_status', 'Please select a valid status.');
            } else {
                setError(status, 'err_bugs_status', '');
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>






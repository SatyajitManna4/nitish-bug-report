 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BUG STATUS CLAIM PAGE</title>
</head>
<body>
    <h1>BUG STATUS CLAIM PAGE FOR DEVELOPER</h1>
    <form action="<?= site_url('lead/update/' . $bug['bugs_id']) ?>" method="post">
        <?= csrf_field() ?>
        <label>STATUS</label>
        <br><br>    
        <select name="bugs_status" onchange="showReason(this.value)" required>
            <option value="">Select Status</option>
            <?php if (session()->get('users_role') === 'lead'): ?>
                <?php if ($bug['bugs_status'] === 'closed'): ?>
                    <option value="reopen">reopen</option>
                <?php elseif ($bug['bugs_status'] === 'fixed'): ?>
                    <option value="closed">closed</option>
                <?php endif; ?>
            <?php endif; ?>
        </select>

    
        <div id="reason_div" style="display: none;">
            <br>
            <label>REASON</label>
            <br><br>
            <input type="text" id="reason_input" name="bugs_reason" placeholder="Enter proper reason">
        </div>

        <br><br>
        <button type="submit">submit</button>
    </form>

    <script>
        function showReason(status) {
            var box = document.getElementById('reason_div');
            var input = document.getElementById('reason_input');

            if (status === 'reopen') {
                box.style.display = 'block';
                input.required = true;
            } else {
                box.style.display = 'none';
                input.required = false;
            }
        }
    </script>
</body>
</html>

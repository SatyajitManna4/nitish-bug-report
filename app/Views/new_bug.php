<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADD NEW BUG</title>
</head>
<body>
    <h1>add new bug</h1>
    <form action="<?=site_url('add_bug')?>" method="post">
        <?=csrf_field() ?>
        <label>BUG TITLE</label>
        <br><br>
        <input type="text" name="bugs_title" required>
        <br><br>

        <label>BUG DESCRIPTION</label>
        <br><br>
        <textarea name="bugs_steps_to_reproduce" rows="4" cols="20"></textarea>
        <br><br>

        <labeL>SEVERITY</labeL>
        <br><br>
        <select name="bugs_severity" required>
            <option value="select severity">Select Severity</option>
            <option value="high">high</option>
            <option value="low">low</option>
            <option value="critical">critical</option>
            <option value="medium">medium</option>
        </select>
        <br><br>
        <labeL>STATUS</labeL>
        <br><br>
        <select name="bugs_status" required>
            <option value="">Select Status</option>
            <?php if (session()->get('users_role') === 'reporter'): ?>
            <option value="open">open</option>
            <?php endif; ?>
            <?php if (session()->get('users_role') === 'developer'): ?>
            <option value="claimed">claimed</option>
            <option value="fixed">fixed</option>
            <?php endif; ?>
            <?php if (session()->get('users_role') === 'lead'): ?>
            <option value="reopen">reopen</option>
            <option value="closed">closed</option>
            <?php endif; ?>
        </select>
        <br><br>

        <button type="submit">submit</button>
    </form>
    
</body>
</html>
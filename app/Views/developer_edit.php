<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BUG STATUS CLAIM PAGE</title>
</head>
<body>
    <h1>BUG STATUS CLAIM PAGE FOR DEVELOPER</h1>
    <form action="<?=site_url('developer/update/'.$bug['bugs_id'])?>" method="post">
        <?=csrf_field() ?>       
        <labeL>STATUS</labeL>
        <br><br>
        <select name="bugs_status" required>
        <option value="">Select Status</option>
        <?php if (session()->get('users_role') === 'developer'): ?>
        <?php if (in_array($bug['bugs_status'], ['open', 'reopen'], true)): ?>
            <option value="claimed">Claimed</option>
        <?php elseif ($bug['bugs_status'] === 'claimed'): ?>
            <option value="fixed">Fixed</option>
        <?php endif; ?>
        <?php endif; ?>

        </select>
        <br><br>

        <button type="submit">submit</button>
    </form>
    
</body>
</html>
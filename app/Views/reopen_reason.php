<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REOPEN REASON</title>
</head>
<body>
    <h2>REOPEN REASON</h2>

    <form action="<?= site_url('reopen/')?>" method="post">
        <label>REOPEN</label>
        <br><br>
        <textarea name="bugs_reason" rows="9" cols="8" id=""></textarea>
        <button type="submit">submit</button>
    </form>
    
</body>
</html>
<?php /** @var array $data */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($data['title']) ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($data['title']) ?></h1>
    <ul>
        <li>APP_NAME: <?= htmlspecialchars($data['app_name']) ?></li>
        <li>ORGANIZER: <?= htmlspecialchars($data['organizer']) ?></li>
    </ul>
    <h2>Event List</h2>
    <?php foreach ($data['events'] as $event): ?>
        <div style="margin-bottom: 16px; padding: 12px; border: 1px solid #ccc;">
            <p><strong>Title:</strong> <?= htmlspecialchars($event['title']) ?></p>
            <p><strong>Location:</strong> <?= htmlspecialchars($event['location']) ?></p>
            <p><strong>Status:</strong> <?= $event['tickets_available'] > 0 ? 'Open' : 'Sold Out' ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>

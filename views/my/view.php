<?php
/** @var array $favouriteClothing */
use models\User;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="/views/my/myStyle.css" rel="stylesheet">
</head>
<body>
<?php if (!empty($favouriteClothing)): ?>
    <?php foreach ($favouriteClothing as $item): ?>
        <div class="clothing-item" <?php echo $item['id']; ?>>
            <p class="clothing-image"><img src="/<?php echo $item['image'];  ?> " alt='image clothing'></p>
            <h2 class="clothing-name"><?php echo $item['name']; ?></h2>
            <p class="clothing-description"><?php echo $item['description']; ?></p>
            <?php if (!(new User())->isAdmin()) : ?>
                <button class="clothing" onclick="window.location.href='/my/delete/<?php echo $item['clothing_id'];?>'">Скасувати бронювання</button>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php else: ?>
<div class="no-clothing">
    <p class="no-clothing-p">У вас ще немає активних бронювань.</p>
</div>
<?php endif; ?>
</body>
</html>



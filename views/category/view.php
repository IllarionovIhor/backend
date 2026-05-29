<?php
/** @var array $category */
/** @var array $clothing */
/** @var string $selectedGender */
use models\User;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="/views/category/categoryStyle.css" rel="stylesheet">
</head>
<body>
<div class="filter-container">
    <form method="GET" class="filter-form">
        <label for="gender">Фільтр за родом:</label>
        <select id="gender" name="gender">
            <option value="" <?= $selectedGender === '' ? 'selected' : '' ?>>Усі</option>
            <option value="female" <?= $selectedGender === 'female' ? 'selected' : '' ?>>Жіночий</option>
            <option value="male" <?= $selectedGender === 'male' ? 'selected' : '' ?>>Чоловічий</option>
            <option value="unisex" <?= $selectedGender === 'unisex' ? 'selected' : '' ?>>Унісекс</option>
        </select>
        <button type="submit">Фільтрувати</button>
    </form>
</div>
<?php if (!empty($clothing)): ?>
    <?php foreach ($clothing as $item): ?>
        <div class="clothing-item">
            <p class="clothing-image"><img class='view' src="/<?php echo $item['image']; ?>"></p>
            <h2 class="clothing-name"><?php echo $item['name']; ?></h2>
            <p class="clothing-description"><?php echo $item['description']; ?></p>
            <p class="clothing-gender">Рід: <?php echo $item['gender'] === 'female' ? 'жіночий' : ($item['gender'] === 'male' ? 'чоловічий' : 'унісекс'); ?></p>
            <?php if (!(new User())->isAdmin()) : ?>
                <?php if ((new User())->isLogged()) : ?>
                    <button class="clothing" onclick="window.location.href='/my/clothing/<?php echo $item['id']; ?>'">Забронювати</button>
                <?php else: ?>
                    <button class="clothing" onclick="window.location.href='/client/sign'">Забронювати</button>
                <?php endif; ?>
            <?php endif; ?>
            <?php if ((new User())->isAdmin()) : ?>
                <button type="submit" class="delete-view-item" onclick="window.location.href='/clothing/delete/<?php echo $item['id']; ?>'">Видалити</button>
                <button type="submit" class="edit-view-item" onclick="window.location.href='/clothing/update/<?php echo $item['id']; ?>'">Змінити</button>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>

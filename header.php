<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Direction des Services Topographiques</title>
</head>
<body>
    <?php 
        $menu = [
            'Acceuil' => 'index.php',
            'Services' => [
                'Levés Topographiques' => 'lt.php',
                'Cartographie et SIG' => 'sig.php',
                'Gestion foncière et cadastrale' => 'gfc.php', 
                'Conseils et assistance technique' =>'cat.php'
            ],
            'Documentation' => 'doc.php',
            'Contact' => 'contact.php',
            'A propos' => 'about.php'
        ];
    ?>

    <nav class="navbar">
        <div class="logo">Direction des Services Topographiques</div>
        <input type="checkbox" id="toggle">
        <label for="toggle" class="menu-icon">&#9776;</label>
        <ul class="menu">
            <?php foreach ($menu as $label => $item): ?>
                <?php if(is_array($item)): ?>
                    <li class="dropdown">
                        <a href="#"><?=htmlspecialchars($label) ?></a>
                        <ul class="submenu">
                            <?php foreach($item as $subLabel => $subLink): ?>
                                <li><a href="<?=htmlspecialchars($subLink)?>">
                                    <?=htmlspecialchars($subLabel)?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php else: ?>
                    <li><a href="<?=htmlspecialchars($item)?>">
                        <?= htmlspecialchars($label)?></a>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </nav>
</body>
</html>
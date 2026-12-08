<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Demo</title>

    <style>
        body{
            display: grid;
            place-items: center;
            height: 100vh;
            margin: 0;
            font-family: sans-serif;
        }
    </style>
</head>
<body>

    <?php
//        $name = "THE MASTER PEACE";
//        $read = true;
//
//        if ($read) {
//            $message = "Yes, I have read the $name";
//        } else {
//            $message = "I have not read the $name";
//        }

    $lists = [
            [
                    'name' => 'Do Me Favor',
                    'author' => 'A. G',
                    'purchaseUrl' => 'http://purchasebook'
            ]
    ]
    ?>

<!--    <p>-->
<!--        --><?php //= $lists[1] ?>
<!--    </p>-->

    <ul>
        <?php foreach ($lists as $list): ?>
            <li>
            <a href="<?= $list['purchaseUrl'] ?>">
                 <?= $list['name'] ?></a>
        </li>
        <?php endforeach; ?>
    <ul>

</body>
</html>
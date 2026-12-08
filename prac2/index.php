<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnArray</title>
</head>
<body>
                <!-- ARRAYS -->
    <h1>A LIST OF BOOKS TO PURCHASE</h1>

    <?php 
        $books = [
            "The Reason I Am Not Like You",
            "The Rich Dad & The Poor Dad",
            "The School of Money"
        ]
    ?>

    <ul>
        <!-- <li>The Reason I Am Not Like You</li>
        <li>The Rich Dad & The Poor Dad</li>
        <li>The School of Money</li> -->
        <?php 
        // diff methods of displaying the lists 
            // method 1:
            // foreach ($books as $book){
            //     // echo "<li>Hello</li>";
            //     echo "<li>$book</li>";
            //     // echo "<li>" . $book . "</li>";
            // }

            // method 2:
                foreach ($books as $book) : ?>
                    <li><?= $book ?></li>
                <?php endforeach; ?>
    </ul>
    
</body>
</html>
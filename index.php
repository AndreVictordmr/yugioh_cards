<?php 
    require_once "lib/lista_card.php";

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/style.css">
        <title>TCG YU-GI-OH Cards LISTS</title>
    </head>
    <body>
        <div>
            <h1>ArcheType Exodia</h1>
            <?php for($i=0;$i<count($exodia);$i++){
                $card=mostrandoCard($exodia[$i])["data"]['0']?>
                    <div>
                    <figure>
                        <img src="<?=$card["card_images"]['0']['image_url_small'] ?>" alt="">
                    </figure>
                    <p><b>Nome: </b><?= $card['name']?></p>
                    <p><b>Descriçao: </b><?=$card['desc']?></p>
                </div>
            <?php }?>
        </div>
    </body>
</html>
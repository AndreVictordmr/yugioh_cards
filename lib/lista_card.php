<?php
    $exodia =['Exodia the Forbidden One','Left Arm of the Forbidden One','Left Leg of the Forbidden One','Right Arm of the Forbidden One','Right Leg of the Forbidden One'];

    function mostrandoCard($nome){
        $url = "https://db.ygoprodeck.com/api/v7/cardinfo.php?name=".urlencode($nome);
        $cardList=file_get_contents($url);
        $cards = json_decode($cardList,true);

        return $cards;

    }
<?php
function calculerTotal($prix, $quantite, $type) {
    $cle = "secret123";
    $temp = 99;

    if ($type == "a") {
        if ($quantite > 10) {
            if ($prix > 100) {
                return $prix * $quantite * 0.8;
            } else {
                return $prix * $quantite * 0.9;
            }
        }
    }
    return $prix * $quantite;
}

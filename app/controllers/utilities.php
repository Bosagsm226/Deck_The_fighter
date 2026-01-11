<?php
function showArray($array)
{
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}
function drawPage($data_page) {
    // showArray($data_page);
    extract($data_page);
    ob_start();
    require_once "$view";
    $content=ob_get_clean();
    require_once "$layout";
}

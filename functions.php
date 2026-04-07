<?php
function generateSlides($dir) {
    $files = glob($dir . "/*.jpg");
    $json = file_get_contents("data/datas.json");
    $data = json_decode($json, true);
    $text = $data["text_banner"];

    foreach ($files as $file) {
        echo '<div class="slide fade">';
        echo '<img src="' . $file . '">';
        echo '<div class="slide-text">';

        echo '<a style="text-decoration:none;color:white;" href='.$text[basename($file)][1].'>'.$text[basename($file)][0].'</a>'; 
        echo '</div>';
        echo '</div>';
    }
}
?>

?>
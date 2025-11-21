<?php
require "model.php";
$posts = getBillets();

ob_start();
require "vueAccueil.php";
$content = ob_get_clean();

require "gabarit.php";
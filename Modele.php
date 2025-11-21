<?php
function getBillets() {
    $db = new PDO("mysql:host=localhost;dbname=mon_blog;charset=utf8", "root", "");
    return $db->query("SELECT * FROM T_BILLET ORDER BY BIL_ID DESC");
}
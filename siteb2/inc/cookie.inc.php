<?php
$visitCounter = 0;

if (isset($_COOKIE['visitCounter'])) {
    $visitCounter = (int)$_COOKIE['visitCounter'];
}
$visitCounter++;

$lastVisit = "";

if (isset($_COOKIE['lastVisit'])) {
    $lastVisit = date('d-m-Y H:i:s', $_COOKIE['lastVisit']);
}

// Условие, чтобы куки устанавливались только один раз в день
if (!isset($_COOKIE['lastVisit']) || date('d-m-Y', $_COOKIE['lastVisit']) != date('d-m-Y')) {
    setcookie('visitCounter', $visitCounter, 0x7FFFFFFF);
    setcookie('lastVisit', time(), 0x7FFFFFFF);
}

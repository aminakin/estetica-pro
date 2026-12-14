<?php

/**
 * @var $arParams;
 */

$url = $arParams['URL'];

// Удаляем GET-параметры (?...) и якоря (#...), затем приводим к одному слешу в конце
$cleanUrl = rtrim(preg_replace('/[?#].*/', '', $url), '/') . '/';

$GLOBALS['canonicalUrl'] = 'https://' . $_SERVER['HTTP_HOST'] . htmlspecialcharsbx($cleanUrl);
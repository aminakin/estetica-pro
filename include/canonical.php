<?php

/**
 * @var $arParams;
 */

$url = $arParams['URL'];

// Удаляем GET-параметры (?...) и якоря (#...), затем приводим к одному слешу в конце
$cleanUrl = rtrim(preg_replace('/[?#].*/', '', $url), '/') . '/';

$APPLICATION->AddHeadString('<link rel="canonical" href="' . htmlspecialcharsbx($cleanUrl) . '" />', true);
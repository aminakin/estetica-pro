<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->AddHeadString('<meta name="robots" content="noindex, follow">');
$APPLICATION->SetTitle("Заказ оформлен");
?>

<?php
require_once $_SERVER['DOCUMENT_ROOT'] . getLocalPath('/modules/rover.tinkoff/service/result.php');
?>

<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>
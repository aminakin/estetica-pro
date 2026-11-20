<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

if (isset($GLOBALS['PRODUCT_NOT_FOUND_410']) && $GLOBALS['PRODUCT_NOT_FOUND_410'] === true) {
    // 1. Очищаем буфер вывода, чтобы не отдавать дефолтную страницу
    ob_end_clean();

    // 2. Отправляем статус 410 Gone серверу и поисковикам
    \Bitrix\Main\Context::getCurrent()->getResponse()->setStatus("410 Gone");

    // 3. Подключаем визуальную страницу для пользователя (можно сверстать свою)
    echo 'Товар больше не продаётся';
}
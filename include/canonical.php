<?php

$protocol = (\Bitrix\Main\Context::getCurrent()->getRequest()->isHttps() ? 'https' : 'http') . '://';
$host = $_SERVER['HTTP_HOST'];
$canonicalUrl = $protocol . $host . '/' . $arParams['FOLDER'] . '/';

$APPLICATION->AddHeadString('<link rel="canonical" href="' . htmlspecialcharsbx($canonicalUrl) . '" />', true);
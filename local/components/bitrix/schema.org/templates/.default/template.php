<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arParams */
/** @var array $arResult */

if ($arResult['SCHEMA']) {
    ?>
    <script type="application/ld+json">
        <?=\Bitrix\Main\Web\Json::encode($arResult['SCHEMA'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_SLASHES)?>
    </script>
    <?php
}

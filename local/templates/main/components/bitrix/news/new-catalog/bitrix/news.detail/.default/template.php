<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
if ($arResult['DETAIL_PAGE_URL']) {
    LocalRedirect($arResult['DETAIL_PAGE_URL'], false, '301 Moved Permanently');
} else {
    \Bitrix\Main\Context::getCurrent()->getResponse()->setStatus("410 Gone");
    echo 'Товар больше не продаётся';
}
?>
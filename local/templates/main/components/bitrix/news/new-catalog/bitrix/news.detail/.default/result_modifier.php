<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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

$catalogElementId = $arResult['PROPERTIES']['PRODUCT']['VALUE'];
$arResult['DETAIL_PAGE_URL'] = '';

if ($catalogElementId) {
    $arSelect = ["NAME", "DETAIL_PAGE_URL"];
    $arFilter = ["=ID"=>$catalogElementId];
    $res = CIBlockElement::GetList([], $arFilter, false, [], $arSelect);
    while($ob = $res->GetNextElement()) {
        $arFields = $ob->GetFields();

        if ($arFields['DETAIL_PAGE_URL']) {
            $arResult['DETAIL_PAGE_URL'] = $arFields['DETAIL_PAGE_URL'];
        }
    }

}
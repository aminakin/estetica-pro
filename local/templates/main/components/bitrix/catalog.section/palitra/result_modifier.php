<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var CBitrixComponentTemplate $this
 * @var CatalogSectionComponent $component
 */

$component = $this->getComponent();
$arParams = $component->applyTemplateModifications();

$canonicalUrl = $APPLICATION->GetCurPage(false);
$arResult['CANONICAL_SECTION_URL'] = $canonicalUrl;

$component = $this->__component;
if (is_object($component)) {
    $component->SetResultCacheKeys([
        'CANONICAL_SECTION_URL'
    ]);
}
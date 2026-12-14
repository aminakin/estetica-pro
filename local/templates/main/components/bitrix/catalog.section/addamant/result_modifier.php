<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/**
 * @var CBitrixComponentTemplate $this
 * @var CatalogSectionComponent $component
 */

$component = $this->getComponent();
$arParams = $component->applyTemplateModifications();

global $addCurCurrency;
CModule::IncludeModule("sale");
foreach ($arResult['ITEMS'] as &$item) {

    if (isset($item['OFFERS']) && count($item['OFFERS'])) {

        foreach ($item['OFFERS'] as &$offer) {
            $old_price = $offer['PROPERTIES']['STARAYA_TSENA_1']['VALUE'];
            $old_price = str_replace(',', '.', $old_price);
            $old_price = preg_replace('/[^\d.]*/i', '', $old_price);
            $price[$offer['ID']] = $old_price;
            if($offer['PROPERTIES']['AKTSIONNYY']['VALUE'] == "Да"){
                $action[$offer['ID']] = $offer['PROPERTIES']['AKTSIONNYY']['VALUE'];
            }
            if($offer['PROPERTIES']['SALE_RESNITSY']['VALUE'] == "Да"){
                $action[$offer['ID']] = $offer['PROPERTIES']['SALE_RESNITSY']['VALUE'];
            }

            if ($offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRICE'] >= $old_price)
                continue;

            if (empty($old_price)) {
                continue;
            }

            if ($offer['PROPERTIES']['AKTSIONNYY']['VALUE'] != "Да" && $offer['PROPERTIES']['SALE_RESNITSY']['VALUE'] != "Да") {
                continue;
            }

            if ($offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['RATIO_BASE_PRICE'] != $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['RATIO_PRICE']) {
                continue;
            }

            $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['RATIO_BASE_PRICE']
                = $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRICE'] = $old_price;
            $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRINT_RATIO_BASE_PRICE']
                = $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRINT_PRICE'] = SaleFormatCurrency(
                $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRICE'],
                $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['CURRENCY']
            );

            $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PERCENT'] = round(100 -
                $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['RATIO_PRICE']
                / $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRICE'] * 100);
            //var_export($offer['ITEM_PRICES']);
        }
        foreach ($item['JS_OFFERS'] as &$offer) {

            $old_price = $price[$offer['ID']];

            if (empty($old_price)) {
                continue;
            }

            if ($action[$offer['ID']] != "Да") {
                continue;
            }

            if ($offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRICE'] >= $old_price)
                continue;

            if ($offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRICE'] != $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['RATIO_BASE_PRICE']) {
                continue;
            }
            if (empty($old_price)) {
                continue;
            }

            $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['RATIO_BASE_PRICE']
                = $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRICE'] = $old_price;
            $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRINT_RATIO_BASE_PRICE']
                = $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRINT_PRICE'] = SaleFormatCurrency(
                $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRICE'],
                $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['CURRENCY']
            );

            $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['DISCOUNT'] = $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRICE'] - $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['BASE_PRICE'];
            $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PERCENT'] = round(100 -
                $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['RATIO_PRICE']
                / $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRICE'] * 100);
        }
    } else {
        
        if ($item['PROPERTIES']['AKTSIONNYY']['VALUE'] != 'Да' && $item['PROPERTIES']['SALE_RESNITSY']['VALUE'] != 'Да')
            continue;

        $old_price = $item['PROPERTIES']['STARAYA_TSENA_1']['VALUE'];
        $old_price = str_replace(',', '.', $old_price);
        $old_price = preg_replace('/[^\d.]*/i', '', $old_price);

        if ($item['ITEM_PRICES'][$item['ITEM_PRICE_SELECTED']]['PRICE'] < $old_price) {

            $item['ITEM_PRICES'][$item['ITEM_PRICE_SELECTED']]['RATIO_BASE_PRICE']
                = $item['ITEM_PRICES'][$item['ITEM_PRICE_SELECTED']]['PRICE'] = $old_price;

            $item['ITEM_PRICES'][$item['ITEM_PRICE_SELECTED']]['PRINT_RATIO_BASE_PRICE']
                = $item['ITEM_PRICES'][$item['ITEM_PRICE_SELECTED']]['PRINT_PRICE'] = SaleFormatCurrency(
                $item['ITEM_PRICES'][$item['ITEM_PRICE_SELECTED']]['PRICE'],
                $item['ITEM_PRICES'][$item['ITEM_PRICE_SELECTED']]['CURRENCY']
            );

            $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['DISCOUNT'] = $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['PRICE'] - $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']]['BASE_PRICE'];
            $item['ITEM_PRICES'][$item['ITEM_PRICE_SELECTED']]['PERCENT'] = round(100 -
                $item['ITEM_PRICES'][$item['ITEM_PRICE_SELECTED']]['RATIO_PRICE']
                / $item['ITEM_PRICES'][$item['ITEM_PRICE_SELECTED']]['PRICE'] * 100);
        }
    }
}

if ($arParams['SEO_VALUES']) {
    $arResult['SEO_VALUES'] = $arParams['SEO_VALUES'];
} else if ($arResult['ID']) {
    $ipropValues = new \Bitrix\Iblock\InheritedProperty\SectionValues($arParams['IBLOCK_ID'], $arResult['ID']);

    // Получаем массив всех вычисленных/наследуемых SEO-значений
    $seoValues = $ipropValues->getValues();
    $arResult['SEO_VALUES'] = $seoValues;
}

global $APPLICATION;
$canonicalUrl = $APPLICATION->GetCurPage(false);
$arResult['CANONICAL_SECTION_URL'] = $canonicalUrl;

if (!empty($arResult['ITEMS'])) {

    $sectionTitle = $arResult['SEO_VALUES']['SECTION_PAGE_TITLE'];
    if (empty($sectionTitle)) {
        $sectionTitle = $arResult['NAME'];
    }
    if (empty($sectionTitle)) {
        $sectionTitle = $arResult['IPROPERTY_VALUES']['SECTION_PAGE_TITLE'];
    }

    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => $sectionTitle,
        'url' => 'https://' . $_SERVER['HTTP_HOST'] . $canonicalUrl,
        'numberOfItems' => count($arResult['ITEMS']),
        'image' => $arResult['DETAIL_PICTURE']['SRC'] ? 'https://' . $_SERVER['HTTP_HOST'] . $arResult['DETAIL_PICTURE']['SRC'] : '',
        'offers' => [
            '@type' => 'Offer',
            'url' => $arResult['CANONICAL_PAGE_URL'],
            'priceCurrency' => 'RUB',
            'price' => $arResult['MIN_PRICE']['VALUE'],
            'availability' => 'https://schema.org/InStock',
            'seller' => [
                '@type' => 'Organization',
                '@id' => 'https://www.estetica-pro.ru/#organization',
                'name' => 'Эстетика-PRO',
                'url' => 'https://www.estetica-pro.ru/'
            ]
        ]
    ];

    if ($arResult['PRODUCT']['AVAILABLE'] != 'Y') {
        $data['offers']['availability'] = 'https://schema.org/OutOfStock';
    }

    foreach ($arResult['ITEMS'] as $schemaKey => $schemaItem) {
        $listItem = [
            '@type' => 'ListItem',
            'position' => $schemaKey + 1,
            'item' => [
                '@type' => 'Product',
                'name' => $schemaItem['NAME'],
                'url' => 'https://' . $_SERVER['HTTP_HOST'] . $schemaItem['DETAIL_PAGE_URL'],
                'image' => $schemaItem['PREVIEW_PICTURE']['SRC'] ? 'https://' . $_SERVER['HTTP_HOST'] . $schemaItem['PREVIEW_PICTURE']['SRC'] : '',
                'offers' => [
                    '@type' => 'Offer',
                    'url' => 'https://' . $_SERVER['HTTP_HOST'] . $schemaItem['DETAIL_PAGE_URL'],
                    'priceCurrency' => 'RUB',
                    'price' => $schemaItem['MIN_PRICE']['VALUE'],
                    'availability' => $schemaItem['PRODUCT']['AVAILABLE'] == 'Y' ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                ]
            ],
        ];

        $data['itemListElement'][] = $listItem;
    }

    $arResult['SCHEMA'] = $data;
}

$component = $this->__component;
if (is_object($component)) {
    // Сохраняем ключи, чтобы они были доступны в component_epilog.php даже при отдаче из кеша
    $component->SetResultCacheKeys([
        'SEO_VALUES',
        'CANONICAL_SECTION_URL',
        'SCHEMA'
    ]);
}
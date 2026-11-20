<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

/**
 * @global CMain $APPLICATION
 */

global $APPLICATION;

if (empty($arResult)) {
    return '';
}

debug($arResult);

$items = [];

foreach ($arResult as $key => $item) {
    $fields = [
        '@type' => 'ListItem',
        'position' => $key + 1,
        'name' => $item['TITLE']
    ];

    $protocol = (\Bitrix\Main\Context::getCurrent()->getRequest()->isHttps() ? 'https' : 'http') . '://';
    $host = $_SERVER['HTTP_HOST'];

    if ($key === 0) {

        $fields['item'] = $protocol . $host;
    } elseif ($key + 1 !== count($arResult)) {
        $fields['item'] = $protocol . $host . $item['LINK'];
    }
    
    $items[] = $fields;
}

$items = json_encode($items, JSON_UNESCAPED_UNICODE);

return '<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@type": "BreadcrumbList",
 "itemListElement": ' . $items . '
}
</script>';
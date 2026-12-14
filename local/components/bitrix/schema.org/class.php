<?php

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class ComponentSchemaOrg extends \CBitrixComponent
{
    public function onPrepareComponentParams($arParams): array
    {
        return $arParams;
    }

    public function executeComponent(): void
    {
        $this->arResult['SCHEMA'] = $this->getSchemes();
        $this->includeComponentTemplate();
    }

    private function getDefaultSchema(): array
    {
        global $APPLICATION;

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    '@id' => 'https://www.estetica-pro.ru/#website',
                    'url' => 'https://www.estetica-pro.ru/',
                    'name' => 'Эстетика-PRO',
                    'alternateName' => [
                        'Estetica Pro',
                        'estetica-pro.ru'
                    ],
                    'inLanguage' => 'ru-RU',
                    'publisher' => [
                        '@id' => 'https://www.estetica-pro.ru/#organization'
                    ]
                ],
                [
                    '@type' => 'Store',
                    '@id' => 'https://www.estetica-pro.ru/#organization',
                    'name' => 'Эстетика-PRO',
                    'alternateName' => [
                        'Estetica Pro',
                        'estetica-pro.ru'
                    ],
                    'legalName' => 'ИП Клабукова А.В.',
                    'taxID' => '430400618296',
                    'identifier' => [
                        '@type' => 'PropertyValue',
                        'propertyID' => 'ОГРНИП',
                        'value' => '313432132900012'
                    ],
                    'description' => 'Интернет-магазин и розничный магазин материалов для маникюра в Кирове: гель-лаки, базы, топы, гели. Доставка по России.',
                    'url' => 'https://www.estetica-pro.ru/',
                    'logo' => 'https://www.estetica-pro.ru/local/templates/main/images/svg/logo_new_svg.svg',
                    'image' => 'https://www.estetica-pro.ru/local/templates/main/images/svg/logo_new_svg.svg',
                    'telephone' => '+7-8332-77-68-67',
                    'email' => 'estetica43@yandex.ru',
                    'priceRange' => '₽₽',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'ул. Защитников Отечества, 120',
                        'addressLocality' => 'Киров',
                        'addressRegion' => 'Кировская область',
                        'addressCountry' => 'RU'
                    ],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => [
                                'Monday',
                                'Tuesday',
                                'Wednesday',
                                'Thursday',
                                'Friday'
                            ],
                            'opens' => '09:30',
                            'closes' => '19:00'
                        ],
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => 'Saturday',
                            'opens' => '09:30',
                            'closes' => '18:00'
                        ],
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => 'Sunday',
                            'opens' => '09:30',
                            'closes' => '17:00'
                        ]
                    ],
                    'sameAs' => [
                        'https://t.me/estetica_pro',
                        'https://vk.ru/esteticaproru',
                        'https://www.instagram.com/estetica_pro.ru/',
                        'https://www.youtube.com/@estetica_pro'
                    ]
                ]
            ]
        ];
    }

    public function getSchemes(): array
    {
        global $APPLICATION;

        $schema = SchemaOrg::getInstance()->getData();
        if ($APPLICATION->GetCurPage() === '/') {
            return $this->getDefaultSchema();
        }

        return $schema;
    }
}
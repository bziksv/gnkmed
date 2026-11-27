<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/**
 * Сторонние сервисы и домены, реально используемые на gnkmed.ru (шаблон medical-templates).
 * Единый перечень для всех юридических документов.
 *
 * Шрифты (Open Sans, Roboto), jQuery UI и Slick Carousel размещены локально в
 * /bitrix/templates/medical-templates/vendor/ и не обращаются к внешним CDN.
 */
function gnkmedLegalThirdPartyServices(): array
{
    return [
        [
            'label' => 'сервисы ООО «Яндекс»',
            'name' => 'ООО «Яндекс»',
            'inn' => '7736207543',
            'blocks' => [
                [
                    'urls' => [
                        'https://mc.yandex.ru/',
                    ],
                    'text' => 'сервис Яндекс.Метрики; используется для сбора и анализа статистики посещений, действий пользователей и достижения целей',
                ],
                [
                    'urls' => [
                        'https://api-maps.yandex.ru/',
                        'https://yastatic.net/',
                    ],
                    'text' => 'сервисы Яндекс.Карт и служебный CDN Яндекса; используются при оформлении заказа, выборе пунктов выдачи и в личном кабинете',
                ],
            ],
        ],
        [
            'label' => 'сервис Roistat',
            'name' => 'ООО «Бизнес-аналитика» (Roistat)',
            'inn' => '7709973919',
            'blocks' => [
                [
                    'urls' => [
                        'https://cloud.roistat.com/',
                        'https://cllctr.roistat.com/',
                        'https://roistat.com/',
                    ],
                    'text' => 'сервис Roistat; используется для сквозной аналитики, отслеживания обращений и источников трафика',
                ],
            ],
        ],
        [
            'label' => 'платформа 1С-Битрикс',
            'name' => 'ООО «1С-Битрикс»',
            'inn' => '7717586110',
            'blocks' => [
                [
                    'urls' => [
                        'https://www.1c-bitrix.ru/',
                        'https://bitrix.info/',
                    ],
                    'text' => 'платформа 1С-Битрикс; обеспечивает работу Сайта, корзины, личного кабинета и оформления заказов',
                ],
            ],
        ],
        [
            'label' => 'ООО «Прайм»',
            'name' => 'ООО «Прайм»',
            'inn' => '3665107119',
            'blocks' => [
                [
                    'urls' => [
                        'https://prime-ltd.su/',
                    ],
                    'text' => 'SEO-сопровождение, техническая поддержка сайта, обезличенная аналитика посещаемости',
                ],
            ],
        ],
    ];
}

function gnkmedLegalFormatServiceName(array $service): string
{
    $name = htmlspecialcharsbx($service['name']);
    if (!empty($service['inn'])) {
        $name .= ' (ИНН ' . htmlspecialcharsbx($service['inn']) . ')';
    }

    return $name;
}

function gnkmedLegalFormatThirdPartyUrlLinks(array $urls): string
{
    $parts = [];
    foreach ($urls as $url) {
        $href = htmlspecialcharsbx($url);
        $parts[] = '<a href="' . $href . '" target="_blank" rel="noopener">' . $href . '</a>';
    }

    return implode(', ', $parts);
}

function gnkmedLegalRenderThirdPartyUrlList(): void
{
    echo '<ul class="legal-doc__third-party-list">';
    foreach (gnkmedLegalThirdPartyServices() as $service) {
        $company = gnkmedLegalFormatServiceName($service);
        foreach ($service['blocks'] as $block) {
            echo '<li>' . $company
                . ' — ' . gnkmedLegalFormatThirdPartyUrlLinks($block['urls'])
                . ' — ' . htmlspecialcharsbx($block['text']) . ';</li>';
        }
    }
    echo '</ul>';
}

function gnkmedLegalRenderThirdPartyProcessorsList(): void
{
    gnkmedLegalRenderThirdPartyUrlList();
}

function gnkmedLegalThirdPartyServicesSummary(): string
{
    $labels = array_map(static function (array $service): string {
        return $service['label'];
    }, gnkmedLegalThirdPartyServices());

    return implode(', ', $labels);
}

function gnkmedLegalLocalAssetsNote(): string
{
    return 'Шрифты Open Sans и Roboto, библиотека jQuery UI и компонент Slick Carousel размещены на Сайте локально (каталог шаблона vendor/) и не запрашивают внешние CDN.';
}

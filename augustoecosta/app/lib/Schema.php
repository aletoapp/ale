<?php
declare(strict_types=1);

namespace AEC;

/**
 * JSON-LD (SEO/AEO/GEO — Dossiê 06). Somente fatos visíveis na página.
 * Ficha de entidade única: LegalService (LocalBusiness) + WebSite + WebPage + FAQPage.
 */
final class Schema
{
    public static function graph(): array
    {
        $s = site();
        $a = $s['address'];
        $base = $s['url'];
        $orgId = $base . '/#organization';

        $org = [
            '@type' => ['LegalService', 'LocalBusiness'],
            '@id'   => $orgId,
            'name'  => $s['legal_name'],
            'alternateName' => $s['name'],
            'description' => 'Escritório de advocacia em Serra (ES) com equipe multidisciplinar. Atua em Direito Civil, Previdenciário, Penal, do Trabalho, de Família e do Consumidor, para pessoas físicas e jurídicas.',
            'url'   => $base . '/',
            'logo'  => $base . '/assets/img/logo-mark.png',
            'image' => $base . '/assets/img/og-cover.png',
            'telephone' => $s['phones'][0]['tel'],
            'email' => $s['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $a['street'] . ', ' . $a['district'],
                'addressLocality' => $a['city'],
                'addressRegion' => $a['state'],
                'postalCode' => $a['zip'],
                'addressCountry' => $a['country'],
            ],
            'areaServed' => ['@type' => 'AdministrativeArea', 'name' => 'Espírito Santo'],
            'contactPoint' => array_map(fn($p) => [
                '@type' => 'ContactPoint',
                'telephone' => $p['tel'],
                'contactType' => 'customer service',
                'availableLanguage' => 'pt-BR',
            ], $s['phones']),
            'sameAs' => [$s['instagram'], $s['maps_url']],
            'knowsAbout' => array_column(areas(), 'nome'),
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Áreas de atuação',
                'itemListElement' => array_map(fn($ar) => [
                    '@type' => 'Offer',
                    'itemOffered' => ['@type' => 'Service', 'name' => $ar['nome'], 'description' => $ar['resumo']],
                ], areas()),
            ],
        ];

        // Avaliação agregada (dado público do Perfil da Empresa no Google).
        if ($s['rating']['count'] > 0) {
            $org['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => $s['rating']['value'],
                'bestRating' => '5',
                'worstRating' => '1',
                'ratingCount' => $s['rating']['count'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $org,
                [
                    '@type' => 'WebSite',
                    '@id' => $base . '/#website',
                    'url' => $base . '/',
                    'name' => $s['legal_name'],
                    'inLanguage' => 'pt-BR',
                    'publisher' => ['@id' => $orgId],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $base . '/#webpage',
                    'url' => $base . '/',
                    'name' => 'Augusto & Costa – Advogados | Advocacia em Serra, ES',
                    'isPartOf' => ['@id' => $base . '/#website'],
                    'about' => ['@id' => $orgId],
                    'inLanguage' => 'pt-BR',
                    'dateModified' => $s['updated'],
                ],
                [
                    '@type' => 'FAQPage',
                    '@id' => $base . '/#faq',
                    'mainEntity' => array_map(fn($f) => [
                        '@type' => 'Question',
                        'name' => $f['q'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                    ], faq()),
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => $base . '/']],
                ],
            ],
        ];
    }

    public static function json(): string
    {
        return json_encode(self::graph(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_PRETTY_PRINT);
    }
}

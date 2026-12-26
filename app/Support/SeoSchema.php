<?php

namespace App\Support;

class SeoSchema
{
    public static function person(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            '@id' => route('home').'#person',
            'name' => 'CP Usman Musa Shugaba',
            'alternateName' => ['Usman Musa Shugaba', 'CP Shugaba'],
            'honorificPrefix' => 'CP',
            'jobTitle' => 'Commissioner of Police & Chief Personal Security Officer (CPSO) to the President',
            'description' => 'Nigerian Commissioner of Police, Chief Personal Security Officer (CPSO) to President Bola Ahmed Tinubu, UN peacekeeping veteran, and philanthropist advancing orphan education, clean water boreholes, and youth empowerment.',
            'birthDate' => '1981-01-04',
            'birthPlace' => [
                '@type' => 'Place',
                'name' => 'Unguwan Mu\'azu, Tudun Wada, Kaduna South, Kaduna State, Nigeria',
            ],
            'nationality' => 'Nigerian',
            'image' => asset('assets/images/shugaba/photos/hero-cp-uniform-hd.jpg'),
            'url' => route('home'),
            'alumniOf' => [
                ['@type' => 'CollegeOrUniversity', 'name' => 'Federal Polytechnic, Nasarawa'],
                ['@type' => 'EducationalOrganization', 'name' => 'Nigeria Police Academy, Wudil'],
                ['@type' => 'EducationalOrganization', 'name' => 'Army Secondary School, Abacha Barracks, Abuja'],
            ],
            'award' => [
                'Award of Excellence — Hearing Aid Foundation',
                'Presidential Commendation for Loyalty, Discipline & Vigilance',
                'United Nations Peacekeeping Service Recognition (UNMIL)',
            ],
            'sameAs' => [
                'https://ha.wikipedia.org/wiki/Usman_Musa_Shugaba',
            ],
        ];
    }

    public static function website(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => route('home').'#website',
            'name' => 'CP Usman Musa Shugaba — Official Portal',
            'url' => route('home'),
            'inLanguage' => 'en-NG',
            'publisher' => ['@id' => route('home').'#person'],
        ];
    }

    public static function breadcrumbs(array $items): array
    {
        $list = [];
        foreach (array_values($items) as $index => $item) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    public static function article(array $dispatch, string $url): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $dispatch['title'],
            'description' => $dispatch['excerpt'],
            'image' => [asset($dispatch['image'])],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
            'author' => ['@type' => 'Person', 'name' => 'Office of CP Usman Musa Shugaba'],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Office of CP Usman Musa Shugaba',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('assets/images/favicon.svg'),
                ],
            ],
            'articleSection' => $dispatch['category'] ?? 'Public Service',
            'inLanguage' => 'en-NG',
        ];
    }

    public static function initiative(array $item, string $url): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Project',
            'name' => $item['title'],
            'description' => $item['summary'],
            'image' => asset($item['image']),
            'url' => $url,
            'location' => [
                '@type' => 'Place',
                'name' => $item['location'],
            ],
            'founder' => ['@id' => route('home').'#person'],
        ];
    }

    public static function contactPage(string $email, string $locations): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => 'Contact — Office of CP Usman Musa Shugaba',
            'url' => route('contact'),
            'mainEntity' => [
                '@type' => 'Organization',
                'name' => 'Office of CP Usman Musa Shugaba',
                'email' => $email,
                'areaServed' => $locations,
            ],
        ];
    }
}

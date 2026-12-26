<?php

namespace App\Livewire\Guest;

use App\Models\Award;
use App\Models\Dispatch;
use App\Models\GalleryItem;
use App\Models\Initiative;
use App\Models\SiteSetting;
use App\Support\SeoSchema;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class WelcomeComponent extends Component
{
    public function getSettingsProperty(): array
    {
        $defaults = [
            'hero_badge' => 'Commissioner of Police • Federal Republic of Nigeria',
            'hero_title_main' => 'CP Usman Musa',
            'hero_title_accent' => 'Shugaba',
            'hero_motto' => 'Integrity in Service. Discipline in Command. Compassion for Humanity.',
            'hero_desc' => 'A distinguished Nigerian Police Commissioner, Chief Personal Security Officer (CPSO) to President Bola Ahmed Tinubu, United Nations peacekeeping veteran, and philanthropist educating over 3,000 orphans and funding 45+ community boreholes across Kaduna State.',
            'hero_image' => 'assets/images/shugaba/photos/hero-cp-uniform-hd.jpg',
            'stat_1_num' => '3,000',
            'stat_1_suffix' => '+',
            'stat_1_label' => 'Orphans Educated Free',
            'stat_1_desc' => 'Tuition-free schooling for over 3,000 orphans and underprivileged children in Kaduna.',
            'stat_2_num' => '45',
            'stat_2_suffix' => '+',
            'stat_2_label' => 'Community Boreholes',
            'stat_2_desc' => 'Clean drinking water projects alongside mosque renovations and solar cemetery lighting.',
            'stat_3_num' => '24',
            'stat_3_suffix' => '+',
            'stat_3_label' => 'Years in National Service',
            'stat_3_desc' => 'Enlisted at Police Academy Wudil (Aug 15, 2002), rising to Commissioner of Police.',
            'stat_4_num' => '05',
            'stat_4_suffix' => '',
            'stat_4_label' => 'Executive Security Commands',
            'stat_4_desc' => 'CPSO to the President & former ADC to IGP, First Lady, Kogi & Nasarawa Governors.',
            'quote_text' => 'True service in uniform is measured not only by the strength with which we guard the nation, but by the compassion with which we lift the vulnerable, educate the orphan, and leave every community safer and stronger than we found it.',
            'quote_author' => 'CP Usman Musa Shugaba',
            'bio_heading' => 'A Career Defined by Duty, Loyalty, and Quiet Impact',
            'bio_lead' => 'Born on January 4, 1981, in Unguwan Mu\'azu, Tudun Wada District of Kaduna South to Alhaji Musa Baffa and Hajiya Hadiza Musa Baffa, CP Usman Musa Shugaba exemplifies disciplined leadership in Nigeria\'s security architecture.',
            'bio_body' => 'Holding a National Diploma in Crime Management from Federal Polytechnic Nasarawa and a B.Sc. in Criminology (2017), he enlisted at the Nigeria Police Academy, Wudil on August 15, 2002. His distinguished record spans Lafia Crime \'A\' Division, Bauchi CID, UN peacekeeping in Liberia, MOPOL Lagos (2012), JTF operations in Maiduguri and Kano, STF Sector Command in Jos (2013), and ADC duties to former IGP Muhammad Dahiru Abubakar, Governors Aliyu Akwe Doma and Yahaya Bello, and First Lady Aisha Buhari—culminating in his appointment as CPSO to President Bola Ahmed Tinubu.',
        ];

        return array_merge($defaults, SiteSetting::allAsMap());
    }

    public function getAwardsProperty(): array
    {
        if (Schema::hasTable('awards') && Award::query()->where('is_published', true)->exists()) {
            return Award::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn ($a) => [
                    'category' => $a->category,
                    'year' => $a->year_label,
                    'title' => $a->title,
                    'issuer' => $a->issuer,
                    'image' => $a->image,
                    'citation' => $a->citation,
                ])
                ->toArray();
        }

        return [
            [
                'category' => 'Humanitarian Award',
                'year' => 'Excellence',
                'title' => 'Award of Excellence — Hearing Aid Foundation',
                'issuer' => 'Hearing Aid Foundation (Gidauniyar Taimakon Ji)',
                'image' => 'assets/images/shugaba/awards/hearing-aid-foundation-award.svg',
                'citation' => 'Documented recognition conferred by the Hearing Aid Foundation (Kyautar Nagarta ta Gidauniyar Taimakon Ji) honouring CP Usman Musa Shugaba\'s sustained philanthropy and community welfare interventions.',
            ],
            [
                'category' => 'Presidential Honour',
                'year' => '2026',
                'title' => 'Presidential Commendation for Loyalty, Discipline & Vigilance',
                'issuer' => 'The Presidency, Federal Republic of Nigeria',
                'image' => 'assets/images/shugaba/awards/presidential-commendation.svg',
                'citation' => 'Formally commended by President Bola Ahmed Tinubu on his 45th birthday (January 4, 2026) for exemplary professionalism, loyalty, discipline, vigilance, and dedication as Chief Personal Security Officer (CPSO) to the President.',
            ],
        ];
    }

    public function getFeaturedInitiativesProperty(): array
    {
        if (Schema::hasTable('initiatives') && Initiative::query()->where('is_published', true)->exists()) {
            $query = Initiative::query()->where('is_published', true);
            $featured = (clone $query)->where('is_featured', true)->orderBy('sort_order')->take(3)->get();
            $rows = $featured->isNotEmpty() ? $featured : $query->orderBy('sort_order')->take(3)->get();

            return $rows->map(fn ($i) => [
                'id' => $i->id,
                'category_label' => $i->category_label,
                'location' => $i->location,
                'impact' => $i->impact,
                'title' => $i->title,
                'summary' => $i->summary,
                'image' => $i->image,
                'fit' => $i->fit,
            ])->toArray();
        }

        return [
            [
                'id' => 1,
                'category_label' => 'Education',
                'location' => 'Kaduna State',
                'impact' => '3,000+ Students',
                'title' => 'Free Education & Orphan School',
                'summary' => 'Providing tuition-free schooling and holistic educational support for over 3,000 orphans and underprivileged children across Kaduna.',
                'image' => 'assets/images/shugaba/photos/orphan-school-kaduna.jpg',
                'fit' => 'contain',
            ],
            [
                'id' => 2,
                'category_label' => 'Infrastructure',
                'location' => 'Kaduna State',
                'impact' => '45+ Boreholes',
                'title' => 'Boreholes, Mosques & Solar Security',
                'summary' => 'Over 45 community boreholes, mosque construction and renovations, plus perimeter fencing and solar lighting protecting local cemeteries.',
                'image' => 'assets/images/shugaba/photos/kaduna-solar-streetlights.jpg',
                'fit' => 'center',
            ],
            [
                'id' => 4,
                'category_label' => 'Youth & Careers',
                'location' => 'Nigeria & Abroad',
                'impact' => 'Empowerment',
                'title' => 'Careers, SME Grants & Football Sponsorship',
                'summary' => 'Placing youths across Police, Military, Immigration, FRSC, NSCDC & corporate firms, empowering women with capital, and sponsoring footballers to London, Saudi Arabia & Dubai.',
                'image' => 'assets/images/shugaba/photos/community-reception-crowd.jpg',
                'fit' => 'top',
            ],
        ];
    }

    public function getFeaturedDispatchesProperty(): array
    {
        if (Schema::hasTable('dispatches') && Dispatch::query()->where('is_published', true)->exists()) {
            $query = Dispatch::query()->where('is_published', true);
            $featured = (clone $query)->where('is_featured', true)->orderBy('sort_order')->take(3)->get();
            $rows = $featured->isNotEmpty() ? $featured : $query->orderBy('sort_order')->take(3)->get();

            return $rows->map(fn ($d) => [
                'id' => $d->id,
                'category' => $d->category,
                'date_label' => $d->date_label,
                'read_time' => $d->read_time,
                'title' => $d->title,
                'excerpt' => $d->excerpt,
                'image' => $d->image,
                'fit' => $d->fit,
            ])->toArray();
        }

        return [
            [
                'id' => 1,
                'category' => 'Public Service',
                'date_label' => 'Jan 2026 • State House',
                'read_time' => '4 min read',
                'title' => 'President Tinubu Commends CP Shugaba on His 45th Birthday',
                'excerpt' => 'Reflections on leading executive security at the State House with quiet diligence, loyalty, and institutional integrity.',
                'image' => 'assets/images/shugaba/photos/presidential-congratulations-2026.jpg',
                'fit' => 'contain',
            ],
            [
                'id' => 4,
                'category' => 'Leadership',
                'date_label' => 'Career Milestone',
                'read_time' => '3 min read',
                'title' => 'From Wudil to Commissioner of Police: Two Decades of Duty',
                'excerpt' => 'Tracing a distinguished record across UN peacekeeping, MOPOL Lagos, JTF, STF Jos, and five executive protection commands.',
                'image' => 'assets/images/shugaba/photos/rank-decoration-ceremony.jpg',
                'fit' => 'top',
            ],
            [
                'id' => 3,
                'category' => 'Infrastructure',
                'date_label' => 'Kaduna Impact',
                'read_time' => '3 min read',
                'title' => '45+ Boreholes, Renovated Mosques & Illuminated Roads',
                'excerpt' => 'Practical neighbourhood infrastructure strengthening clean water access, places of worship, and evening safety for families.',
                'image' => 'assets/images/shugaba/gallery/mosque-project.jpg',
                'fit' => 'center',
            ],
        ];
    }

    public function getGalleryProperty(): array
    {
        if (Schema::hasTable('gallery_items') && GalleryItem::query()->where('is_published', true)->exists()) {
            return GalleryItem::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn ($g) => [
                    'category' => $g->category,
                    'category_label' => $g->category_label,
                    'location' => $g->location,
                    'title' => $g->title,
                    'caption' => $g->caption,
                    'image' => $g->image,
                    'fit' => $g->fit,
                ])
                ->toArray();
        }

        return [
            [
                'category' => 'executive',
                'category_label' => 'Executive Service',
                'location' => 'Abuja, FCT',
                'title' => 'CP Usman Musa Shugaba — Official Uniform Portrait',
                'caption' => 'Commissioner of Police and Chief Personal Security Officer (CPSO) to President Bola Ahmed Tinubu.',
                'image' => 'assets/images/shugaba/photos/hero-cp-uniform-hd.jpg',
                'fit' => 'top',
            ],
            [
                'category' => 'community',
                'category_label' => 'Community Outreach',
                'location' => 'Kaduna State',
                'title' => 'Community Solar Street Lighting Project',
                'caption' => 'Illuminated residential corridors in Kaduna fitted with solar-powered street lighting.',
                'image' => 'assets/images/shugaba/photos/kaduna-solar-streetlights.jpg',
                'fit' => 'center',
            ],
            [
                'category' => 'education',
                'category_label' => 'Education & Youth',
                'location' => 'Kaduna State',
                'title' => 'Orphanage School — 3,000+ Children Educated Free',
                'caption' => 'Tuition-free school educating over 3,000 orphans and underprivileged children.',
                'image' => 'assets/images/shugaba/photos/orphan-school-kaduna.jpg',
                'fit' => 'contain',
            ],
        ];
    }

    public function render()
    {
        return view('livewire.guest.welcome-component', [
            'settings' => $this->settings,
            'awards' => $this->awards,
            'featuredInitiatives' => $this->featuredInitiatives,
            'featuredDispatches' => $this->featuredDispatches,
            'gallery' => $this->gallery,
        ])->layout('layouts.guest', [
            'title' => 'CP Usman Musa Shugaba — Official Portal | Public Service, Leadership & Philanthropy',
            'description' => $this->settings['hero_desc'],
            'keywords' => 'CP Usman Musa Shugaba, Usman Musa Shugaba, Commissioner of Police Nigeria, CPSO President Bola Tinubu, Kaduna philanthropy, orphan education Kaduna, 45 boreholes Kaduna, Unguwan Muazu',
            'canonical' => route('home'),
            'ogType' => 'website',
            'ogImage' => asset($this->settings['hero_image']),
            'ogImageAlt' => 'CP Usman Musa Shugaba — Commissioner of Police, Federal Republic of Nigeria',
            'jsonLd' => [
                SeoSchema::person(),
                SeoSchema::website(),
            ],
        ]);
    }
}

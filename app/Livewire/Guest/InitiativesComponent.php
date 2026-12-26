<?php

namespace App\Livewire\Guest;

use App\Models\Initiative;
use App\Support\SeoSchema;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Url;
use Livewire\Component;

class InitiativesComponent extends Component
{
    #[Url(as: 'category', except: 'all')]
    public string $activeCategory = 'all';
    #[Url(as: 'item')]
    public ?int $selectedId = null;

    public function setCategory(string $category): void
    {
        $this->activeCategory = $category;
    }

    public function openInitiative(int $id): void
    {
        $this->selectedId = $id;
    }

    public function closeInitiative(): void
    {
        $this->selectedId = null;
    }

    public function getInitiativesProperty(): array
    {
        if (Schema::hasTable('initiatives') && Initiative::query()->where('is_published', true)->exists()) {
            return Initiative::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn ($i) => [
                    'id' => $i->id,
                    'category' => $i->category,
                    'category_label' => $i->category_label,
                    'location' => $i->location,
                    'title' => $i->title,
                    'impact' => $i->impact,
                    'image' => $i->image,
                    'fit' => $i->fit,
                    'summary' => $i->summary,
                    'details' => $i->details,
                ])
                ->toArray();
        }

        return [
            [
                'id' => 1,
                'category' => 'education',
                'category_label' => 'Education',
                'location' => 'Kaduna State',
                'title' => 'Orphanage School & Free Basic Education',
                'impact' => '3,000+ Orphans & Underprivileged Children Educated',
                'image' => 'assets/images/shugaba/photos/orphan-school-kaduna.jpg',
                'fit' => 'contain',
                'summary' => 'Established a dedicated orphanage school providing free education to over 3,000 orphans and underprivileged children in Kaduna.',
                'details' => 'Recognizing that lasting security begins with opportunity and literacy, CP Usman Musa Shugaba founded an orphanage school where more than 3,000 orphans and vulnerable children receive completely free education. The programme covers tuition, learning supplies, and structured mentorship, alongside academic scholarships for deserving youths pursuing higher education.',
            ],
            [
                'id' => 2,
                'category' => 'infrastructure',
                'category_label' => 'Infrastructure',
                'location' => 'Kaduna State Communities',
                'title' => '45+ Community Boreholes Water Network',
                'impact' => 'Over 45 Boreholes Sunk Across Kaduna',
                'image' => 'assets/images/shugaba/photos/kaduna-solar-streetlights.jpg',
                'fit' => 'center',
                'summary' => 'Sunk over 45 community boreholes across Kaduna State neighbourhoods to guarantee reliable, clean daily drinking water.',
                'details' => 'Access to clean drinking water transforms family health and relieves women and children of long daily walks. Through direct grassroots interventions across Unguwan Mu\'azu, Kaduna South, and neighbouring communities, CP Shugaba has funded more than 45 boreholes delivering dependable water access year-round.',
            ],
            [
                'id' => 3,
                'category' => 'infrastructure',
                'category_label' => 'Infrastructure',
                'location' => 'Kaduna State',
                'title' => 'Mosque Construction, Renovation & Cemetery Security',
                'impact' => 'Renovated Mosques, Perimeter Fencing & Solar Lighting',
                'image' => 'assets/images/shugaba/gallery/mosque-project.jpg',
                'fit' => 'center',
                'summary' => 'Building and renovating community mosques alongside fencing and solar-lighting cemeteries to protect burial grounds from vandals.',
                'details' => 'Blending civic stewardship with security foresight, CP Shugaba has financed the construction and renovation of mosques across Kaduna communities, as well as perimeter wall fencing and solar lighting for public cemeteries—safeguarding burial grounds against criminal desecration and improving neighbourhood safety after dark.',
            ],
            [
                'id' => 4,
                'category' => 'youth',
                'category_label' => 'Youth & Careers',
                'location' => 'Nigeria-Wide & Corporate Sector',
                'title' => 'Youth Career Placements & SME Business Capital',
                'impact' => 'Police, Military, Immigration, FRSC, NSCDC & Women SMEs',
                'image' => 'assets/images/shugaba/photos/community-reception-crowd.jpg',
                'fit' => 'top',
                'summary' => 'Facilitating youth recruitment across Nigeria\'s uniformed services and corporate organizations, plus business capital grants for youth and women.',
                'details' => 'CP Shugaba has played an instrumental role in helping unemployed youths secure careers across the Nigeria Police Force, Nigerian Army, Nigerian Air Force, Nigerian Navy, Nigeria Immigration Service (NIS), Federal Road Safety Corps (FRSC), Nigeria Security and Civil Defence Corps (NSCDC), and major corporate institutions—while also providing direct SME capital empowerment to youths and women.',
            ],
            [
                'id' => 5,
                'category' => 'youth',
                'category_label' => 'Youth & Careers',
                'location' => 'London • Saudi Arabia • Dubai',
                'title' => 'International Football Sponsorships & Seasonal Relief',
                'impact' => 'Youth Football Abroad + Ramadan & Christmas Food Aid',
                'image' => 'assets/images/shugaba/photos/community-event-blue-agbada.jpg',
                'fit' => 'top',
                'summary' => 'Sponsoring talented young footballers to clubs in London, Saudi Arabia, and Dubai, alongside annual Ramadan and Christmas food distribution.',
                'details' => 'Believing in both talent development and compassionate welfare, CP Shugaba has sponsored promising Nigerian youths to football clubs in London, Saudi Arabia, and Dubai, awarded academic scholarships to meritorious students, and consistently distributes food relief packages during Ramadan and Christmas to widows, the elderly, persons with disabilities, and less privileged families.',
            ],
            [
                'id' => 6,
                'category' => 'security',
                'category_label' => 'Security & Peace',
                'location' => 'Liberia • Lagos • Maiduguri • Kano • Jos',
                'title' => 'Peacekeeping, MOPOL & Task Force Stabilization',
                'impact' => 'UNMIL • MOPOL Lagos (2012) • JTF & STF Jos (2013)',
                'image' => 'assets/images/shugaba/photos/cpso-state-visit-uk.jpg',
                'fit' => 'top',
                'summary' => 'Operational security leadership spanning UN peacekeeping in Liberia, MOPOL Lagos, JTF Maiduguri & Kano, and STF Sector Command in Jos.',
                'details' => 'Drawing on international peacekeeping service in Liberia, Unit Command with MOPOL Lagos (2012), Joint Task Force operations in Maiduguri and Kano, and Special Task Force Sector Command in Jos (2013), CP Shugaba champions disciplined, community-trusted security leadership across Nigeria.',
            ],
        ];
    }

    public function render()
    {
        $items = $this->initiatives;
        $filtered = $this->activeCategory === 'all'
            ? $items
            : array_values(array_filter($items, fn ($item) => $item['category'] === $this->activeCategory));

        $selected = $this->selectedId
            ? collect($items)->firstWhere('id', $this->selectedId)
            : null;

        $counts = [
            'all' => count($items),
            'education' => count(array_filter($items, fn ($item) => $item['category'] === 'education')),
            'infrastructure' => count(array_filter($items, fn ($item) => $item['category'] === 'infrastructure')),
            'youth' => count(array_filter($items, fn ($item) => $item['category'] === 'youth')),
            'security' => count(array_filter($items, fn ($item) => $item['category'] === 'security')),
        ];

        $canonical = $selected
            ? route('initiatives', ['item' => $selected['id']])
            : route('initiatives');

        $schemas = [
            SeoSchema::breadcrumbs([
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Initiatives & Philanthropy', 'url' => route('initiatives')],
            ]),
        ];
        if ($selected) {
            $schemas[] = SeoSchema::initiative($selected, $canonical);
        }

        return view('livewire.guest.initiatives-component', [
            'filteredInitiatives' => $filtered,
            'selectedInitiative' => $selected,
            'counts' => $counts,
        ])->layout('layouts.guest', [
            'title' => $selected ? $selected['title'].' — CP Usman Musa Shugaba' : 'Initiatives & Philanthropy — CP Usman Musa Shugaba',
            'description' => $selected ? $selected['summary'] : 'Explore CP Usman Musa Shugaba\'s documented humanitarian work: 3,000+ orphans educated free, 45+ boreholes, mosque renovations, SME grants, Ramadan & Christmas relief, and international youth football sponsorships.',
            'keywords' => 'CP Usman Musa Shugaba philanthropy, orphan school Kaduna, 45 boreholes Kaduna, solar street lights Kaduna, youth empowerment Nigeria, SME grants Kaduna',
            'canonical' => $canonical,
            'ogType' => $selected ? 'article' : 'website',
            'ogImage' => $selected ? asset($selected['image']) : asset('assets/images/shugaba/photos/orphan-school-kaduna.jpg'),
            'ogImageAlt' => $selected ? $selected['title'] : 'CP Usman Musa Shugaba Community Initiatives in Kaduna',
            'jsonLd' => $schemas,
        ]);
    }
}

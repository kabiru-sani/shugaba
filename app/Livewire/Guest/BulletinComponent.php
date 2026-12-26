<?php

namespace App\Livewire\Guest;

use App\Models\Dispatch;
use App\Support\SeoSchema;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Url;
use Livewire\Component;

class BulletinComponent extends Component
{
    #[Url(as: 'category', except: 'all')]
    public string $activeCategory = 'all';
    #[Url(as: 'dispatch')]
    public ?int $selectedId = null;

    public function setCategory(string $category): void
    {
        $this->activeCategory = $category;
    }

    public function openArticle(int $id): void
    {
        $this->selectedId = $id;
    }

    public function closeArticle(): void
    {
        $this->selectedId = null;
    }

    public function getArticlesProperty(): array
    {
        if (Schema::hasTable('dispatches') && Dispatch::query()->where('is_published', true)->exists()) {
            return Dispatch::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn ($d) => [
                    'id' => $d->id,
                    'category' => $d->category,
                    'date' => $d->date_label,
                    'read_time' => $d->read_time,
                    'title' => $d->title,
                    'image' => $d->image,
                    'fit' => $d->fit,
                    'excerpt' => $d->excerpt,
                    'body' => $d->bodyParagraphs(),
                ])
                ->toArray();
        }

        return [
            [
                'id' => 1,
                'category' => 'Public Service',
                'date' => 'January 4, 2026 • State House',
                'read_time' => '4 min read',
                'title' => 'President Tinubu Commends CP Usman Musa Shugaba on His 45th Birthday',
                'image' => 'assets/images/shugaba/photos/presidential-congratulations-2026.jpg',
                'fit' => 'contain',
                'excerpt' => 'The Presidency formally acknowledged CP Shugaba\'s loyalty, discipline, vigilance, and executive security leadership as Chief Personal Security Officer.',
                'body' => [
                    'Marking his 45th birthday on January 4, 2026, President Bola Ahmed Tinubu formally commended Commissioner of Police Usman Musa Shugaba for his steadfast loyalty, vigilance, discipline, and professionalism in safeguarding the Presidency and national institutions.',
                    'Appointed Chief Personal Security Officer (CPSO) to the President in May 2023, CP Shugaba brought more than two decades of field and executive protection experience to the State House—spanning the Nigeria Police Academy Wudil (2002), Lafia Crime \'A\' Division, Bauchi CID, UN peacekeeping in Liberia, MOPOL Lagos (2012), JTF operations in Maiduguri and Kano, and STF Sector Command in Jos (2013).',
                    'His executive protection record previously included serving as Aide-de-Camp to former IGP Muhammad Dahiru Abubakar, former Nasarawa Governor Aliyu Akwe Doma, former Kogi Governor Yahaya Bello, and former First Lady Aisha Muhammadu Buhari (who decorated him as Assistant Commissioner of Police in June 2022).',
                ],
            ],
            [
                'id' => 2,
                'category' => 'Philanthropy',
                'date' => 'Kaduna Impact Report',
                'read_time' => '3 min read',
                'title' => 'Over 3,000 Orphans & Underprivileged Children Educated Free in Kaduna',
                'image' => 'assets/images/shugaba/photos/orphan-school-kaduna.jpg',
                'fit' => 'contain',
                'excerpt' => 'How CP Shugaba\'s orphanage school, academic scholarships, and Hearing Aid Foundation-honoured outreach are transforming young lives.',
                'body' => [
                    'Education sits at the heart of CP Usman Musa Shugaba\'s humanitarian vision. Through an orphanage school established in Kaduna, more than 3,000 orphans and underprivileged children receive tuition-free education in a structured, supportive learning environment.',
                    'Complemented by academic scholarships for deserving youths and seasonal Ramadan and Christmas food relief packages for widows, the elderly, and persons with disabilities, these interventions have earned broad community acclaim—including the Award of Excellence from the Hearing Aid Foundation (Gidauniyar Taimakon Ji).',
                ],
            ],
            [
                'id' => 3,
                'category' => 'Infrastructure',
                'date' => 'Kaduna Community Development',
                'read_time' => '3 min read',
                'title' => '45+ Community Boreholes, Mosque Renovations & Solar Cemetery Protection',
                'image' => 'assets/images/shugaba/photos/kaduna-solar-streetlights.jpg',
                'fit' => 'center',
                'excerpt' => 'Practical neighbourhood infrastructure across Kaduna South—clean drinking water, renovated mosques, perimeter fencing, and solar security lighting.',
                'body' => [
                    'Across Unguwan Mu\'azu, Tudun Wada, and wider Kaduna State, CP Shugaba has funded more than 45 community boreholes providing clean, dependable water close to residential households.',
                    'In parallel, he has constructed and renovated community mosques and delivered perimeter fencing and solar lighting around local cemeteries to prevent vandalism and grave desecration—enhancing dignity, safety, and collective peace of mind.',
                ],
            ],
            [
                'id' => 4,
                'category' => 'Leadership',
                'date' => 'Youth & Sports Empowerment',
                'read_time' => '4 min read',
                'title' => 'Uniformed Service Placements, SME Capital Grants & International Football Sponsorships',
                'image' => 'assets/images/shugaba/photos/rank-decoration-ceremony.jpg',
                'fit' => 'top',
                'excerpt' => 'Opening pathways for Nigerian youth into federal security agencies, corporate careers, small businesses, and football clubs in London, Saudi Arabia, and Dubai.',
                'body' => [
                    'CP Usman Musa Shugaba has championed practical economic and career mobility for young Nigerians—helping qualified youths enter the Nigeria Police Force, Nigerian Army, Air Force, Navy, Immigration Service, Federal Road Safety Corps (FRSC), Civil Defence (NSCDC), and leading corporate organizations.',
                    'Beyond formal employment, he has provided SME capital grants empowering youths and women entrepreneurs, while sponsoring talented young footballers to clubs in London, Saudi Arabia, and Dubai.',
                ],
            ],
        ];
    }

    public function getPressResourcesProperty(): array
    {
        return [
            [
                'source' => 'Wikipedia (Hausa)',
                'title' => 'Usman Musa Shugaba — Complete Biographical Entry & References',
                'url' => 'https://ha.wikipedia.org/wiki/Usman_Musa_Shugaba',
            ],
            [
                'source' => 'Premium Times',
                'title' => 'Aisha Buhari Decorates Police ADC Usman Shugaba With New Rank (June 2022)',
                'url' => 'https://www.premiumtimesng.com/news/more-news/538678-aisha-buhari-decorates-police-adc-with-new-rank-html',
            ],
            [
                'source' => 'Gazette Nigeria',
                'title' => 'Aisha Buhari Decorates ADC Shugaba as Assistant Commissioner of Police',
                'url' => 'https://gazetteer.com/aisha-buhari-decorates-adc-shugaba-as-assistant-commissioner-of-police/',
            ],
            [
                'source' => 'Inside Business Nigeria',
                'title' => 'Background & Profile Coverage of Usman Shugaba',
                'url' => 'https://insidebusiness.ng/110696/aisha-buharis-aide-usman-shugaba-released/',
            ],
        ];
    }

    public function render()
    {
        $items = $this->articles;
        $filtered = $this->activeCategory === 'all'
            ? $items
            : array_values(array_filter($items, fn ($item) => $item['category'] === $this->activeCategory));

        $selected = $this->selectedId
            ? collect($items)->firstWhere('id', $this->selectedId)
            : null;

        $canonical = $selected
            ? route('bulletin', ['dispatch' => $selected['id']])
            : route('bulletin');

        $schemas = [
            SeoSchema::breadcrumbs([
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Bulletin & Press Archives', 'url' => route('bulletin')],
            ]),
        ];
        if ($selected) {
            $schemas[] = SeoSchema::article($selected, $canonical);
        }

        return view('livewire.guest.bulletin-component', [
            'filteredArticles' => $filtered,
            'selectedArticle' => $selected,
            'pressResources' => $this->pressResources,
        ])->layout('layouts.guest', [
            'title' => $selected ? $selected['title'].' — CP Usman Musa Shugaba' : 'Bulletin & Press Archives — CP Usman Musa Shugaba',
            'description' => $selected ? $selected['excerpt'] : 'Dispatches, public service milestones, philanthropy reports, and verified press references for Commissioner of Police Usman Musa Shugaba.',
            'keywords' => 'CP Usman Musa Shugaba news, President Tinubu CPSO commendation, Shugaba bulletin, Kaduna community development updates, Premium Times Usman Shugaba',
            'canonical' => $canonical,
            'ogType' => $selected ? 'article' : 'website',
            'ogImage' => $selected ? asset($selected['image']) : asset('assets/images/shugaba/photos/presidential-congratulations-2026.jpg'),
            'ogImageAlt' => $selected ? $selected['title'] : 'Bulletin & Press Archives — Office of CP Usman Musa Shugaba',
            'jsonLd' => $schemas,
        ]);
    }
}

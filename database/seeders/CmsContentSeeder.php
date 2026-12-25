<?php

namespace Database\Seeders;

use App\Models\Award;
use App\Models\ContactMessage;
use App\Models\Dispatch;
use App\Models\GalleryItem;
use App\Models\Initiative;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CmsContentSeeder extends Seeder
{
    public function run(): void
    {
        // Default Executive Admin Account
        User::query()->updateOrCreate(
            ['email' => 'admin@cpums.com'],
            [
                'name' => 'Office of CP Shugaba',
                'password' => Hash::make('Shugaba@2026'),
                'email_verified_at' => now(),
            ]
        );

        // Site Settings
        $settings = [
            ['hero_badge', 'Commissioner of Police • Federal Republic of Nigeria', 'hero'],
            ['hero_title_main', 'CP Usman Musa', 'hero'],
            ['hero_title_accent', 'Shugaba', 'hero'],
            ['hero_motto', 'Integrity in Service. Discipline in Command. Compassion for Humanity.', 'hero'],
            ['hero_desc', 'A distinguished Nigerian Police Commissioner, Chief Personal Security Officer (CPSO) to President Bola Ahmed Tinubu, United Nations peacekeeping veteran, and philanthropist educating over 3,000 orphans and funding 45+ community boreholes across Kaduna State.', 'hero'],
            ['hero_image', 'assets/images/shugaba/photos/hero-cp-uniform-hd.jpg', 'hero'],

            ['stat_1_num', '3,000', 'metrics'],
            ['stat_1_suffix', '+', 'metrics'],
            ['stat_1_label', 'Orphans Educated Free', 'metrics'],
            ['stat_1_desc', 'Tuition-free schooling for over 3,000 orphans and underprivileged children in Kaduna.', 'metrics'],

            ['stat_2_num', '45', 'metrics'],
            ['stat_2_suffix', '+', 'metrics'],
            ['stat_2_label', 'Community Boreholes', 'metrics'],
            ['stat_2_desc', 'Clean drinking water projects alongside mosque renovations and solar cemetery lighting.', 'metrics'],

            ['stat_3_num', '24', 'metrics'],
            ['stat_3_suffix', '+', 'metrics'],
            ['stat_3_label', 'Years in National Service', 'metrics'],
            ['stat_3_desc', 'Enlisted at Police Academy Wudil (Aug 15, 2002), rising to Commissioner of Police.', 'metrics'],

            ['stat_4_num', '05', 'metrics'],
            ['stat_4_suffix', '', 'metrics'],
            ['stat_4_label', 'Executive Security Commands', 'metrics'],
            ['stat_4_desc', 'CPSO to the President & former ADC to IGP, First Lady, Kogi & Nasarawa Governors.', 'metrics'],

            ['quote_text', 'True service in uniform is measured not only by the strength with which we guard the nation, but by the compassion with which we lift the vulnerable, educate the orphan, and leave every community safer and stronger than we found it.', 'editorial'],
            ['quote_author', 'CP Usman Musa Shugaba', 'editorial'],

            ['bio_heading', 'A Career Defined by Duty, Loyalty, and Quiet Impact', 'biography'],
            ['bio_lead', 'Born on January 4, 1981, in Unguwan Mu\'azu, Tudun Wada District of Kaduna South to Alhaji Musa Baffa and Hajiya Hadiza Musa Baffa, CP Usman Musa Shugaba exemplifies disciplined leadership in Nigeria\'s security architecture.', 'biography'],
            ['bio_body', 'Holding a National Diploma in Crime Management from Federal Polytechnic Nasarawa and a B.Sc. in Criminology (2017), he enlisted at the Nigeria Police Academy, Wudil on August 15, 2002. His distinguished record spans Lafia Crime \'A\' Division, Bauchi CID, UN peacekeeping in Liberia, MOPOL Lagos (2012), JTF operations in Maiduguri and Kano, STF Sector Command in Jos (2013), and ADC duties to former IGP Muhammad Dahiru Abubakar, Governors Aliyu Akwe Doma and Yahaya Bello, and First Lady Aisha Buhari—culminating in his appointment as CPSO to President Bola Ahmed Tinubu.', 'biography'],

            ['contact_email', 'info@cpums.com', 'contact'],
            ['contact_locations', 'Abuja, FCT & Kaduna South, Kaduna State, Nigeria', 'contact'],
            ['contact_hours', 'Monday – Friday, 9:00 AM – 5:00 PM (WAT)', 'contact'],
            ['footer_tagline', 'Dedicated to disciplined national service, executive security excellence, and lasting humanitarian impact across Kaduna, Abuja, and the Federal Republic of Nigeria.', 'contact'],
        ];

        foreach ($settings as [$key, $value, $group]) {
            SiteSetting::query()->firstOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        }

        // Initiatives
        if (Initiative::query()->count() === 0) {
            $initiatives = [
                [
                    'category' => 'education',
                    'category_label' => 'Education',
                    'location' => 'Kaduna State',
                    'title' => 'Orphanage School & Free Basic Education',
                    'impact' => '3,000+ Orphans & Underprivileged Children Educated',
                    'image' => 'assets/images/shugaba/photos/orphan-school-kaduna.jpg',
                    'fit' => 'contain',
                    'summary' => 'Established a dedicated orphanage school providing free education to over 3,000 orphans and underprivileged children in Kaduna.',
                    'details' => 'Recognizing that lasting security begins with opportunity and literacy, CP Usman Musa Shugaba founded an orphanage school where more than 3,000 orphans and vulnerable children receive completely free education. The programme covers tuition, learning supplies, and structured mentorship, alongside academic scholarships for deserving youths pursuing higher education.',
                    'is_featured' => true,
                    'sort_order' => 1,
                ],
                [
                    'category' => 'infrastructure',
                    'category_label' => 'Infrastructure',
                    'location' => 'Kaduna State Communities',
                    'title' => '45+ Community Boreholes Water Network',
                    'impact' => 'Over 45 Boreholes Sunk Across Kaduna',
                    'image' => 'assets/images/shugaba/photos/kaduna-solar-streetlights.jpg',
                    'fit' => 'center',
                    'summary' => 'Sunk over 45 community boreholes across Kaduna State neighbourhoods to guarantee reliable, clean daily drinking water.',
                    'details' => 'Access to clean drinking water transforms family health and relieves women and children of long daily walks. Through direct grassroots interventions across Unguwan Mu\'azu, Kaduna South, and neighbouring communities, CP Shugaba has funded more than 45 boreholes delivering dependable water access year-round.',
                    'is_featured' => true,
                    'sort_order' => 2,
                ],
                [
                    'category' => 'infrastructure',
                    'category_label' => 'Infrastructure',
                    'location' => 'Kaduna State',
                    'title' => 'Mosque Construction, Renovation & Cemetery Security',
                    'impact' => 'Renovated Mosques, Perimeter Fencing & Solar Lighting',
                    'image' => 'assets/images/shugaba/gallery/mosque-project.jpg',
                    'fit' => 'center',
                    'summary' => 'Building and renovating community mosques alongside fencing and solar-lighting cemeteries to protect burial grounds from vandals.',
                    'details' => 'Blending civic stewardship with security foresight, CP Shugaba has financed the construction and renovation of mosques across Kaduna communities, as well as perimeter wall fencing and solar lighting for public cemeteries—safeguarding burial grounds against criminal desecration and improving neighbourhood safety after dark.',
                    'is_featured' => false,
                    'sort_order' => 3,
                ],
                [
                    'category' => 'youth',
                    'category_label' => 'Youth & Careers',
                    'location' => 'Nigeria-Wide & Corporate Sector',
                    'title' => 'Youth Career Placements & SME Business Capital',
                    'impact' => 'Police, Military, Immigration, FRSC, NSCDC & Women SMEs',
                    'image' => 'assets/images/shugaba/photos/community-reception-crowd.jpg',
                    'fit' => 'top',
                    'summary' => 'Facilitating youth recruitment across Nigeria\'s uniformed services and corporate organizations, plus business capital grants for youth and women.',
                    'details' => 'CP Shugaba has played an instrumental role in helping unemployed youths secure careers across the Nigeria Police Force, Nigerian Army, Nigerian Air Force, Nigerian Navy, Nigeria Immigration Service (NIS), Federal Road Safety Corps (FRSC), Nigeria Security and Civil Defence Corps (NSCDC), and major corporate institutions—while also providing direct SME capital empowerment to youths and women.',
                    'is_featured' => true,
                    'sort_order' => 4,
                ],
                [
                    'category' => 'youth',
                    'category_label' => 'Youth & Careers',
                    'location' => 'London • Saudi Arabia • Dubai',
                    'title' => 'International Football Sponsorships & Seasonal Relief',
                    'impact' => 'Youth Football Abroad + Ramadan & Christmas Food Aid',
                    'image' => 'assets/images/shugaba/photos/community-event-blue-agbada.jpg',
                    'fit' => 'top',
                    'summary' => 'Sponsoring talented young footballers to clubs in London, Saudi Arabia, and Dubai, alongside annual Ramadan and Christmas food distribution.',
                    'details' => 'Believing in both talent development and compassionate welfare, CP Shugaba has sponsored promising Nigerian youths to football clubs in London, Saudi Arabia, and Dubai, awarded academic scholarships to meritorious students, and consistently distributes food relief packages during Ramadan and Christmas to widows, the elderly, persons with disabilities, and less privileged families.',
                    'is_featured' => false,
                    'sort_order' => 5,
                ],
                [
                    'category' => 'security',
                    'category_label' => 'Security & Peace',
                    'location' => 'Liberia • Lagos • Maiduguri • Kano • Jos',
                    'title' => 'Peacekeeping, MOPOL & Task Force Stabilization',
                    'impact' => 'UNMIL • MOPOL Lagos (2012) • JTF & STF Jos (2013)',
                    'image' => 'assets/images/shugaba/photos/cpso-state-visit-uk.jpg',
                    'fit' => 'top',
                    'summary' => 'Operational security leadership spanning UN peacekeeping in Liberia, MOPOL Lagos, JTF Maiduguri & Kano, and STF Sector Command in Jos.',
                    'details' => 'Drawing on international peacekeeping service in Liberia, Unit Command with MOPOL Lagos (2012), Joint Task Force operations in Maiduguri and Kano, and Special Task Force Sector Command in Jos (2013), CP Shugaba champions disciplined, community-trusted security leadership across Nigeria.',
                    'is_featured' => false,
                    'sort_order' => 6,
                ],
            ];

            foreach ($initiatives as $row) {
                Initiative::query()->create($row);
            }
        }

        // Dispatches (Bulletin)
        if (Dispatch::query()->count() === 0) {
            $dispatches = [
                [
                    'category' => 'Public Service',
                    'date_label' => 'January 4, 2026 • State House',
                    'read_time' => '4 min read',
                    'title' => 'President Tinubu Commends CP Usman Musa Shugaba on His 45th Birthday',
                    'image' => 'assets/images/shugaba/photos/presidential-congratulations-2026.jpg',
                    'fit' => 'contain',
                    'excerpt' => 'The Presidency formally acknowledged CP Shugaba\'s loyalty, discipline, vigilance, and executive security leadership as Chief Personal Security Officer.',
                    'body' => "Marking his 45th birthday on January 4, 2026, President Bola Ahmed Tinubu formally commended Commissioner of Police Usman Musa Shugaba for his steadfast loyalty, vigilance, discipline, and professionalism in safeguarding the Presidency and national institutions.\n\nAppointed Chief Personal Security Officer (CPSO) to the President in May 2023, CP Shugaba brought more than two decades of field and executive protection experience to the State House—spanning the Nigeria Police Academy Wudil (2002), Lafia Crime 'A' Division, Bauchi CID, UN peacekeeping in Liberia, MOPOL Lagos (2012), JTF operations in Maiduguri and Kano, and STF Sector Command in Jos (2013).\n\nHis executive protection record previously included serving as Aide-de-Camp to former IGP Muhammad Dahiru Abubakar, former Nasarawa Governor Aliyu Akwe Doma, former Kogi Governor Yahaya Bello, and former First Lady Aisha Muhammadu Buhari (who decorated him as Assistant Commissioner of Police in June 2022).",
                    'is_featured' => true,
                    'sort_order' => 1,
                ],
                [
                    'category' => 'Philanthropy',
                    'date_label' => 'Kaduna Impact Report',
                    'read_time' => '3 min read',
                    'title' => 'Over 3,000 Orphans & Underprivileged Children Educated Free in Kaduna',
                    'image' => 'assets/images/shugaba/photos/orphan-school-kaduna.jpg',
                    'fit' => 'contain',
                    'excerpt' => 'How CP Shugaba\'s orphanage school, academic scholarships, and Hearing Aid Foundation-honoured outreach are transforming young lives.',
                    'body' => "Education sits at the heart of CP Usman Musa Shugaba's humanitarian vision. Through an orphanage school established in Kaduna, more than 3,000 orphans and underprivileged children receive tuition-free education in a structured, supportive learning environment.\n\nComplemented by academic scholarships for deserving youths and seasonal Ramadan and Christmas food relief packages for widows, the elderly, and persons with disabilities, these interventions have earned broad community acclaim—including the Award of Excellence from the Hearing Aid Foundation (Gidauniyar Taimakon Ji).",
                    'is_featured' => false,
                    'sort_order' => 2,
                ],
                [
                    'category' => 'Infrastructure',
                    'date_label' => 'Kaduna Community Development',
                    'read_time' => '3 min read',
                    'title' => '45+ Community Boreholes, Mosque Renovations & Solar Cemetery Protection',
                    'image' => 'assets/images/shugaba/photos/kaduna-solar-streetlights.jpg',
                    'fit' => 'center',
                    'excerpt' => 'Practical neighbourhood infrastructure across Kaduna South—clean drinking water, renovated mosques, perimeter fencing, and solar security lighting.',
                    'body' => "Across Unguwan Mu'azu, Tudun Wada, and wider Kaduna State, CP Shugaba has funded more than 45 community boreholes providing clean, dependable water close to residential households.\n\nIn parallel, he has constructed and renovated community mosques and delivered perimeter fencing and solar lighting around local cemeteries to prevent vandalism and grave desecration—enhancing dignity, safety, and collective peace of mind.",
                    'is_featured' => true,
                    'sort_order' => 3,
                ],
                [
                    'category' => 'Leadership',
                    'date_label' => 'Career Milestone & Empowerment',
                    'read_time' => '4 min read',
                    'title' => 'Uniformed Service Placements, SME Capital Grants & International Football Sponsorships',
                    'image' => 'assets/images/shugaba/photos/rank-decoration-ceremony.jpg',
                    'fit' => 'top',
                    'excerpt' => 'Opening pathways for Nigerian youth into federal security agencies, corporate careers, small businesses, and football clubs in London, Saudi Arabia, and Dubai.',
                    'body' => "CP Usman Musa Shugaba has championed practical economic and career mobility for young Nigerians—helping qualified youths enter the Nigeria Police Force, Nigerian Army, Air Force, Navy, Immigration Service, Federal Road Safety Corps (FRSC), Civil Defence (NSCDC), and leading corporate organizations.\n\nBeyond formal employment, he has provided SME capital grants empowering youths and women entrepreneurs, while sponsoring talented young footballers to clubs in London, Saudi Arabia, and Dubai.",
                    'is_featured' => true,
                    'sort_order' => 4,
                ],
            ];

            foreach ($dispatches as $row) {
                Dispatch::query()->create($row);
            }
        }

        // Awards
        if (Award::query()->count() === 0) {
            $awards = [
                [
                    'category' => 'Humanitarian Award',
                    'year_label' => 'Excellence',
                    'title' => 'Award of Excellence — Hearing Aid Foundation',
                    'issuer' => 'Hearing Aid Foundation (Gidauniyar Taimakon Ji)',
                    'image' => 'assets/images/shugaba/awards/hearing-aid-foundation-award.svg',
                    'citation' => 'Documented recognition conferred by the Hearing Aid Foundation (Kyautar Nagarta ta Gidauniyar Taimakon Ji) honouring CP Usman Musa Shugaba\'s sustained philanthropy and community welfare interventions.',
                    'sort_order' => 1,
                ],
                [
                    'category' => 'Presidential Honour',
                    'year_label' => '2026',
                    'title' => 'Presidential Commendation for Loyalty, Discipline & Vigilance',
                    'issuer' => 'The Presidency, Federal Republic of Nigeria',
                    'image' => 'assets/images/shugaba/awards/presidential-commendation.svg',
                    'citation' => 'Formally commended by President Bola Ahmed Tinubu on his 45th birthday (January 4, 2026) for exemplary professionalism, loyalty, discipline, vigilance, and dedication as Chief Personal Security Officer (CPSO) to the President.',
                    'sort_order' => 2,
                ],
                [
                    'category' => 'International Service',
                    'year_label' => 'UNMIL',
                    'title' => 'United Nations Peacekeeping Service Recognition',
                    'issuer' => 'United Nations Mission in Liberia',
                    'image' => 'assets/images/shugaba/awards/un-peacekeeping-medal.svg',
                    'citation' => 'Honoured for dedicated international peacekeeping service in Liberia, contributing to post-conflict policing standards, civilian safety, and rule-of-law stabilization.',
                    'sort_order' => 3,
                ],
                [
                    'category' => 'Force Leadership',
                    'year_label' => 'NPF',
                    'title' => 'Meritorious Elevation to Commissioner of Police (CP)',
                    'issuer' => 'Nigeria Police Force & Police Service Commission',
                    'image' => 'assets/images/shugaba/awards/commissioner-decoration.svg',
                    'citation' => 'Elevated through the ranks from Police Inspector (Nigeria Police Academy, Wudil, 2003) to Assistant Commissioner of Police (June 2022) and Commissioner of Police in recognition of over two decades of distinguished duty.',
                    'sort_order' => 4,
                ],
                [
                    'category' => 'National Security',
                    'year_label' => '2012–2013',
                    'title' => 'Operational Command & Stabilization Commendation',
                    'issuer' => 'MOPOL Lagos • JTF Maiduguri & Kano • STF Jos',
                    'image' => 'assets/images/shugaba/awards/operational-excellence.svg',
                    'citation' => 'Commended for Unit Command with MOPOL Lagos (2012), Joint Task Force operations in Maiduguri and Kano, and Sector Command with the Special Task Force in Jos (2013)—merit that led to his appointment as ADC to former IGP Muhammad Dahiru Abubakar.',
                    'sort_order' => 5,
                ],
                [
                    'category' => 'Civic Impact',
                    'year_label' => 'Kaduna',
                    'title' => 'Patron of Orphan Education, Water & Youth Progress',
                    'issuer' => 'Unguwan Mu\'azu & Kaduna South Communities',
                    'image' => 'assets/images/shugaba/awards/community-patron-award.svg',
                    'citation' => 'Recognized across Kaduna State for founding an orphan school educating 3,000+ children, sinking 45+ boreholes, building and renovating mosques, fencing and lighting cemeteries, and sponsoring youth into careers and international football.',
                    'sort_order' => 6,
                ],
            ];

            foreach ($awards as $row) {
                Award::query()->create($row);
            }
        }

        // Gallery Items
        if (GalleryItem::query()->count() === 0) {
            $gallery = [
                ['executive', 'Executive Service', 'Abuja, FCT', 'CP Usman Musa Shugaba — Official Uniform Portrait', 'Commissioner of Police and Chief Personal Security Officer (CPSO) to President Bola Ahmed Tinubu.', 'assets/images/shugaba/photos/hero-cp-uniform-hd.jpg', 'top', 1],
                ['executive', 'Executive Service', 'State House, Abuja', 'Presidential Security Duty with President Bola Ahmed Tinubu', 'CP Usman Musa Shugaba on executive close-protection duty behind President Bola Ahmed Tinubu during a high-level diplomatic reception.', 'assets/images/shugaba/photos/cpso-president-tinubu.jpg', 'top', 2],
                ['executive', 'Executive Service', 'United Kingdom • State Visit', 'International Presidential Motorcade Escort', 'Leading presidential security logistics alongside the official state vehicle during an international engagement in the United Kingdom.', 'assets/images/shugaba/photos/cpso-state-visit-uk.jpg', 'top', 3],
                ['education', 'Education & Youth', 'Kaduna State', 'Orphanage School — 3,000+ Children Educated Free', 'Students gathered at the tuition-free school established by CP Usman Musa Shugaba to educate orphans and underprivileged children.', 'assets/images/shugaba/photos/orphan-school-kaduna.jpg', 'contain', 4],
                ['community', 'Community Outreach', 'Kaduna State', 'Community Solar Street Lighting Project', 'Illuminated residential corridors in Kaduna fitted with solar-powered street lighting to enhance night-time community safety.', 'assets/images/shugaba/photos/kaduna-solar-streetlights.jpg', 'center', 5],
                ['executive', 'Executive Service', 'State House, Abuja • June 2022', 'Meritorious Rank Decoration Ceremony', 'Former First Lady Aisha Muhammadu Buhari decorating Usman Musa Shugaba with his new senior police rank insignia.', 'assets/images/shugaba/photos/rank-decoration-ceremony.jpg', 'top', 6],
                ['executive', 'Executive Service', 'January 2026 • State House', 'President Tinubu Congratulates CP Shugaba at 45', 'Official State House celebration honouring CP Usman Musa Shugaba for loyalty, discipline, and vigilance as CPSO to the President.', 'assets/images/shugaba/photos/presidential-congratulations-2026.jpg', 'contain', 7],
                ['community', 'Community Outreach', 'Kaduna South', 'Warm Grassroots Reception With Citizens', 'CP Usman Musa Shugaba greeting jubilant community members and youth during a hometown outreach visit.', 'assets/images/shugaba/photos/community-reception-crowd.jpg', 'top', 8],
                ['executive', 'Executive Service', 'Abuja, FCT', 'Executive Protection as ADC to the First Lady', 'Accompanying former First Lady Aisha Muhammadu Buhari during official public engagements.', 'assets/images/shugaba/photos/adc-first-lady-aisha-buhari.jpg', 'top', 9],
                ['executive', 'Executive Service', 'Nigeria Police Force', 'Commissioner of Police — Service Portrait', 'Seated in Nigeria Police Force uniform bearing Commissioner of Police rank insignia and service ribbons.', 'assets/images/shugaba/photos/cp-uniform-portrait.jpg', 'top', 10],
                ['community', 'Community Outreach', 'Kaduna State', 'Public Gathering & Civic Engagement', 'Attending a community celebration in traditional royal blue attire alongside elders, youth, and stakeholders.', 'assets/images/shugaba/photos/community-event-blue-agbada.jpg', 'top', 11],
                ['executive', 'Executive Service', 'Presidential Security Detail', 'Close-Protection Security Team on Duty', 'Coordinating high-alert executive protection alongside fellow presidential security officers.', 'assets/images/shugaba/photos/presidential-detail-duty.jpg', 'top', 12],
                ['community', 'Community Outreach', 'Kaduna State • CC BY-SA 4.0', 'Mosque Construction, Renovation & Solar Lighting', 'Constructed and renovated community mosques fitted with perimeter gates and solar lighting in Kaduna (Photo: Kwaro1 / Wikimedia Commons).', 'assets/images/shugaba/gallery/mosque-project.jpg', 'center', 13],
                ['education', 'Education & Youth', 'Kaduna South', 'Cultural Heritage & Civic Stewardship', 'Dignified portrait in embroidered traditional white attire reflecting deep roots in Tudun Wada, Kaduna South.', 'assets/images/shugaba/photos/traditional-portrait-white.jpg', 'top', 14],
                ['executive', 'Executive Service', 'State House, Abuja', 'Executive Briefing & Protocol', 'Formal executive portrait during official duties at the State House, Abuja.', 'assets/images/shugaba/photos/state-house-executive-suit.jpg', 'top', 15],
                ['education', 'Education & Youth', 'Kaduna & Abuja', 'Humility & Dedication to Service', 'Official studio portrait reflecting calm composure, faith, and commitment to public service.', 'assets/images/shugaba/photos/portrait-studio-white.jpg', 'top', 16],
            ];

            foreach ($gallery as [$cat, $catLabel, $loc, $title, $cap, $img, $fit, $order]) {
                GalleryItem::query()->create([
                    'category' => $cat,
                    'category_label' => $catLabel,
                    'location' => $loc,
                    'title' => $title,
                    'caption' => $cap,
                    'image' => $img,
                    'fit' => $fit,
                    'sort_order' => $order,
                ]);
            }
        }

        // Sample Executive Correspondence
        if (ContactMessage::query()->count() === 0) {
            ContactMessage::query()->create([
                'name' => 'Mallam Ibrahim Abdullahi',
                'email' => 'ibrahim.abdullahi@kadunasouth.org',
                'organization' => 'Unguwan Mu\'azu Community Council',
                'category' => 'Community & Philanthropy',
                'message' => 'We write on behalf of elders and families in Unguwan Mu\'azu to express deep appreciation for the solar street lighting and community borehole projects, and to share our quarterly maintenance update.',
                'is_read' => false,
            ]);

            ContactMessage::query()->create([
                'name' => 'Hauwa Sani Garba',
                'email' => 'hauwa.garba@northernpress.ng',
                'organization' => 'Northern Civic Review',
                'category' => 'Press & Media',
                'message' => 'Requesting official biographical confirmation and high-resolution approved portraits for our upcoming feature on community philanthropy and orphan education in Kaduna State.',
                'is_read' => true,
            ]);
        }
    }
}

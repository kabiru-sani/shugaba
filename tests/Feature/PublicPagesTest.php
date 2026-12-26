<?php

namespace Tests\Feature;

use App\Livewire\Guest\BulletinComponent;
use App\Livewire\Guest\ContactComponent;
use App\Livewire\Guest\InitiativesComponent;
use App\Livewire\Guest\WelcomeComponent;
use Livewire\Livewire;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_all_public_pages_render_successfully(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('CP Usman Musa')
            ->assertSee('shugaba.css')
            ->assertSee('#030163')
            ->assertSee('3,000')
            ->assertSee('45')
            ->assertSee('Awards &amp; Recognitions', false)
            ->assertSee('Hearing Aid Foundation')
            ->assertSee('Visual Journey of Leadership')
            ->assertDontSee('Receive the Shugaba Community Bulletin');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Biography of')
            ->assertSee('Muhammad Dahiru Abubakar')
            ->assertSee('Farida Usman Shugaba')
            ->assertSee('Aisha Usman Shugaba')
            ->assertSee('MOPOL');

        $this->get(route('initiatives'))
            ->assertOk()
            ->assertSee('3,000+ Orphans')
            ->assertSee('45+ Community Boreholes')
            ->assertSee('London');

        $this->get(route('bulletin'))
            ->assertOk()
            ->assertSee('President Tinubu Commends CP Usman Musa Shugaba')
            ->assertSee('Wikipedia (Hausa)');

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Official Channels')
            ->assertSee('info@cpums.com');
    }

    public function test_home_visual_gallery_renders_all_categories(): void
    {
        Livewire::test(WelcomeComponent::class)
            ->assertSee('Visual Journey of Leadership')
            ->assertSee('Executive Service')
            ->assertSee('Community Outreach')
            ->assertSee('Education &amp; Youth', false)
            ->assertDontSee('Subscribe to Bulletin');
    }

    public function test_initiatives_filtering_and_modal_work(): void
    {
        Livewire::test(InitiativesComponent::class)
            ->call('setCategory', 'education')
            ->assertSee('Orphanage School')
            ->assertDontSee('45+ Community Boreholes Water Network')
            ->call('openInitiative', 1)
            ->assertSet('selectedId', 1)
            ->assertSee('more than 3,000 orphans')
            ->call('closeInitiative')
            ->assertSet('selectedId', null);
    }

    public function test_bulletin_filtering_and_article_modal_work(): void
    {
        Livewire::test(BulletinComponent::class)
            ->call('setCategory', 'Philanthropy')
            ->assertSee('Over 3,000 Orphans')
            ->call('openArticle', 2)
            ->assertSet('selectedId', 2)
            ->assertSee('Hearing Aid Foundation')
            ->call('closeArticle')
            ->assertSet('selectedId', null);
    }

    public function test_deep_linked_share_urls_open_specific_initiative_and_dispatch(): void
    {
        $this->get(route('initiatives', ['item' => 1]))
            ->assertOk()
            ->assertSee('Share Initiative')
            ->assertSee('og:title', false)
            ->assertSee('Orphanage School');

        $this->get(route('bulletin', ['dispatch' => 1]))
            ->assertOk()
            ->assertSee('Share Dispatch')
            ->assertSee('og:image', false)
            ->assertSee('President Tinubu Commends CP Usman Musa Shugaba');
    }

    public function test_seo_meta_json_ld_and_sitemap_work(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('"@type":"Person"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('og:site_name', false);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('og:type" content="profile"', false);

        $this->get(route('bulletin', ['dispatch' => 1]))
            ->assertOk()
            ->assertSee('"@type":"NewsArticle"', false);

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false)
            ->assertSee(route('home'), false)
            ->assertSee(route('about'), false)
            ->assertSee(route('initiatives'), false)
            ->assertSee(route('bulletin'), false);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('noindex, nofollow', false);
    }

    public function test_contact_form_validates_and_submits(): void
    {
        Livewire::test(ContactComponent::class)
            ->set('name', 'Amina Bello')
            ->set('email', 'amina@example.com')
            ->set('organization', 'Kaduna Youth Forum')
            ->set('category', 'Community & Philanthropy')
            ->set('message', 'Requesting partnership details regarding the community scholarship outreach.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true)
            ->assertSee('Your correspondence has been received');
    }
}

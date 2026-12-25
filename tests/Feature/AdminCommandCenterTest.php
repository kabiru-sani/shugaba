<?php

namespace Tests\Feature;

use App\Livewire\Admin\CommandCenter;
use App\Livewire\Guest\ContactComponent;
use App\Models\Award;
use App\Models\ContactMessage;
use App\Models\Dispatch;
use App\Models\GalleryItem;
use App\Models\Initiative;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminCommandCenterTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_admin_to_sovereign_login(): void
    {
        $this->get(route('admin'))->assertRedirect(route('login'));
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Executive Sign In')
            ->assertSee('Sovereign Content');
    }

    public function test_authenticated_admin_can_manage_all_cms_sections_live(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin'))
            ->assertOk()
            ->assertSee('Shugaba CMS')
            ->assertSee('Executive Overview');

        // 1. Update global Hero & Site Identity settings and verify on Homepage
        Livewire::actingAs($admin)
            ->test(CommandCenter::class)
            ->set('settingsForm.hero_title_main', 'CP Usman M.')
            ->set('settingsForm.hero_motto', 'Updated Executive Motto Live')
            ->call('saveSettings')
            ->assertHasNoErrors();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Updated Executive Motto Live');

        // 2. Create & publish Initiative
        Livewire::actingAs($admin)
            ->test(CommandCenter::class)
            ->call('openCreate', 'initiative')
            ->set('initiativeForm.title', 'Kaduna Digital Literacy Hub')
            ->set('initiativeForm.location', 'Kaduna South')
            ->set('initiativeForm.impact', '500 Youths Trained')
            ->set('initiativeForm.summary', 'Equipping youths with modern digital and vocational skills.')
            ->set('initiativeForm.details', 'Full programme details for Kaduna Digital Literacy Hub.')
            ->call('saveInitiative')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('initiatives', ['title' => 'Kaduna Digital Literacy Hub']);
        $this->get(route('initiatives'))->assertSee('Kaduna Digital Literacy Hub');

        // 3. Create Bulletin Dispatch
        Livewire::actingAs($admin)
            ->test(CommandCenter::class)
            ->call('openCreate', 'dispatch')
            ->set('dispatchForm.title', 'State House Security Summit Dispatch')
            ->set('dispatchForm.excerpt', 'Key takeaways from the national executive protection briefing.')
            ->set('dispatchForm.body', "Paragraph one.\n\nParagraph two.")
            ->call('saveDispatch')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('dispatches', ['title' => 'State House Security Summit Dispatch']);

        // 4. Create Award & Gallery Item
        Livewire::actingAs($admin)
            ->test(CommandCenter::class)
            ->call('openCreate', 'award')
            ->set('awardForm.title', 'Distinguished Civic Leadership Plaque')
            ->set('awardForm.issuer', 'Kaduna Elders Forum')
            ->set('awardForm.citation', 'For sustained community philanthropy.')
            ->call('saveAward')
            ->assertHasNoErrors()
            ->call('openCreate', 'gallery')
            ->set('galleryForm.title', 'Kaduna Civic Inspection')
            ->set('galleryForm.location', 'Kaduna')
            ->set('galleryForm.caption', 'Inspecting newly commissioned solar street lights.')
            ->call('saveGallery')
            ->assertHasNoErrors();

        $this->assertSame(1, Award::query()->count());
        $this->assertSame(1, GalleryItem::query()->count());

        // 5. Public Contact submission appears in Admin Inbox and can be read & deleted
        Livewire::test(ContactComponent::class)
            ->set('name', 'Sadiq Lawal')
            ->set('email', 'sadiq@example.com')
            ->set('organization', 'Tudun Wada Youth Network')
            ->set('category', 'Community & Philanthropy')
            ->set('message', 'We would like to request support for our community borehole maintenance.')
            ->call('submit')
            ->assertHasNoErrors();

        $msg = ContactMessage::query()->firstOrFail();
        $this->assertFalse($msg->is_read);

        Livewire::actingAs($admin)
            ->test(CommandCenter::class)
            ->call('setTab', 'inbox')
            ->call('selectMessage', $msg->id)
            ->assertSee('Tudun Wada Youth Network')
            ->call('deleteMessage', $msg->id);

        $this->assertSame(0, ContactMessage::query()->count());
        $this->assertSame(1, Initiative::query()->count());
        $this->assertSame(1, Dispatch::query()->count());
    }
}

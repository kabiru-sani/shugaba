<?php

namespace App\Livewire\Guest;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use App\Support\SeoSchema;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class ContactComponent extends Component
{
    public string $name = '';
    public string $email = '';
    public string $organization = '';
    public string $category = 'General Inquiry';
    public string $message = '';
    public bool $submitted = false;

    public function submit(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'organization' => ['nullable', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        if (Schema::hasTable('contact_messages')) {
            ContactMessage::query()->create($validated);
        }

        $this->submitted = true;
        $this->reset(['name', 'email', 'organization', 'message']);
        $this->category = 'General Inquiry';
    }

    public function render()
    {
        $email = SiteSetting::getValue('contact_email', 'info@cpums.com');
        $locations = SiteSetting::getValue('contact_locations', 'Abuja, FCT & Kaduna South, Kaduna State, Nigeria');

        return view('livewire.guest.contact-component', [
            'contactEmail' => $email,
            'contactLocations' => $locations,
            'contactHours' => SiteSetting::getValue('contact_hours', 'Monday – Friday, 9:00 AM – 5:00 PM (WAT)'),
        ])->layout('layouts.guest', [
            'title' => 'Contact — Office of CP Usman Musa Shugaba',
            'description' => 'Reach the Office of CP Usman Musa Shugaba in Abuja and Kaduna for official correspondence, community initiatives, educational outreach, and press inquiries.',
            'keywords' => 'Contact CP Usman Musa Shugaba, Office of CP Shugaba Abuja Kaduna, official inquiries, community outreach Nigeria',
            'canonical' => route('contact'),
            'ogType' => 'website',
            'jsonLd' => [
                SeoSchema::contactPage($email, $locations),
                SeoSchema::breadcrumbs([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Contact', 'url' => route('contact')],
                ]),
            ],
        ]);
    }
}

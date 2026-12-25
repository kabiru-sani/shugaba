<?php

namespace App\Livewire\Admin;

use App\Models\Award;
use App\Models\ContactMessage;
use App\Models\Dispatch;
use App\Models\GalleryItem;
use App\Models\Initiative;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;

class CommandCenter extends Component
{
    use WithFileUploads;

    #[Url(as: 'tab', except: 'overview')]
    public string $tab = 'overview';

    public string $search = '';
    public string $inboxFilter = 'all';
    public ?int $selectedMessageId = null;
    public bool $mobileSidebarOpen = false;
    public ?string $toast = null;

    // Slide-over drawer state
    public bool $drawerOpen = false;
    public string $drawerType = '';
    public ?int $editingId = null;

    // Uploadable file inputs
    public $photoUpload = null;
    public $heroPhotoUpload = null;

    // Form state for Initiatives
    public array $initiativeForm = [
        'category' => 'education',
        'location' => '',
        'title' => '',
        'impact' => '',
        'image' => 'assets/images/shugaba/photos/orphan-school-kaduna.jpg',
        'fit' => 'center',
        'summary' => '',
        'details' => '',
        'is_featured' => false,
        'is_published' => true,
        'sort_order' => 1,
    ];

    // Form state for Bulletin Dispatches
    public array $dispatchForm = [
        'category' => 'Public Service',
        'date_label' => '',
        'read_time' => '3 min read',
        'title' => '',
        'image' => 'assets/images/shugaba/photos/presidential-congratulations-2026.jpg',
        'fit' => 'center',
        'excerpt' => '',
        'body' => '',
        'is_featured' => false,
        'is_published' => true,
        'sort_order' => 1,
    ];

    // Form state for Awards
    public array $awardForm = [
        'category' => 'Humanitarian Award',
        'year_label' => '2026',
        'title' => '',
        'issuer' => '',
        'image' => 'assets/images/shugaba/awards/presidential-commendation.svg',
        'citation' => '',
        'is_published' => true,
        'sort_order' => 1,
    ];

    // Form state for Gallery Items
    public array $galleryForm = [
        'category' => 'executive',
        'location' => '',
        'title' => '',
        'caption' => '',
        'image' => 'assets/images/shugaba/photos/hero-cp-uniform-hd.jpg',
        'fit' => 'top',
        'is_published' => true,
        'sort_order' => 1,
    ];

    // Global Site Settings Form
    public array $settingsForm = [];

    // Admin Account Form
    public string $profileName = '';
    public string $profileEmail = '';
    public string $currentPassword = '';
    public string $newPassword = '';
    public string $newPasswordConfirmation = '';

    public function mount(): void
    {
        $this->loadSettings();

        $user = Auth::user();
        if ($user) {
            $this->profileName = $user->name;
            $this->profileEmail = $user->email;
        }
    }

    protected function loadSettings(): void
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
            'bio_body' => 'Holding a National Diploma in Crime Management from Federal Polytechnic Nasarawa and a B.Sc. in Criminology (2017), he enlisted at the Nigeria Police Academy, Wudil on August 15, 2002.',
            'contact_email' => 'info@cpums.com',
            'contact_locations' => 'Abuja, FCT & Kaduna South, Kaduna State, Nigeria',
            'contact_hours' => 'Monday – Friday, 9:00 AM – 5:00 PM (WAT)',
            'footer_tagline' => 'Dedicated to disciplined national service, executive security excellence, and lasting humanitarian impact across Kaduna, Abuja, and the Federal Republic of Nigeria.',
        ];

        $this->settingsForm = array_merge($defaults, SiteSetting::allAsMap());
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
        $this->search = '';
        $this->mobileSidebarOpen = false;
        $this->toast = null;

        if ($tab === 'inbox' && ! $this->selectedMessageId) {
            $first = ContactMessage::query()->latest()->first();
            $this->selectedMessageId = $first?->id;
        }
    }

    public function dismissToast(): void
    {
        $this->toast = null;
    }

    protected function flashToast(string $message): void
    {
        $this->toast = $message;
    }

    protected function storePublicImage($uploadedFile, string $prefix): string
    {
        $dir = public_path('assets/images/shugaba/uploads');
        if (! File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $ext = strtolower($uploadedFile->getClientOriginalExtension() ?: 'jpg');
        $filename = $prefix.'-'.now()->format('YmdHis').'-'.Str::random(6).'.'.$ext;
        $target = $dir.DIRECTORY_SEPARATOR.$filename;

        File::copy($uploadedFile->getRealPath(), $target);

        return 'assets/images/shugaba/uploads/'.$filename;
    }

    /* =========================================================================
       GLOBAL SETTINGS STUDIO
    ========================================================================= */
    public function saveSettings(): void
    {
        $this->validate([
            'settingsForm.hero_title_main' => ['required', 'string', 'max:120'],
            'settingsForm.hero_motto' => ['required', 'string', 'max:255'],
            'settingsForm.hero_desc' => ['required', 'string', 'max:1000'],
            'settingsForm.contact_email' => ['required', 'email', 'max:255'],
            'heroPhotoUpload' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($this->heroPhotoUpload) {
            $this->settingsForm['hero_image'] = $this->storePublicImage($this->heroPhotoUpload, 'hero');
            $this->heroPhotoUpload = null;
        }

        foreach ($this->settingsForm as $key => $value) {
            $group = match (true) {
                str_starts_with($key, 'hero_') => 'hero',
                str_starts_with($key, 'stat_') => 'metrics',
                str_starts_with($key, 'quote_') => 'editorial',
                str_starts_with($key, 'bio_') => 'biography',
                default => 'contact',
            };
            SiteSetting::setValue($key, (string) $value, $group);
        }

        $this->flashToast('Site identity & homepage settings published live.');
    }

    /* =========================================================================
       SLIDE-OVER DRAWER OPEN / CLOSE
    ========================================================================= */
    public function openCreate(string $type): void
    {
        $this->drawerType = $type;
        $this->editingId = null;
        $this->photoUpload = null;
        $this->resetValidation();

        if ($type === 'initiative') {
            $this->initiativeForm = [
                'category' => 'education',
                'location' => 'Kaduna State',
                'title' => '',
                'impact' => '',
                'image' => 'assets/images/shugaba/photos/orphan-school-kaduna.jpg',
                'fit' => 'center',
                'summary' => '',
                'details' => '',
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => (int) Initiative::query()->max('sort_order') + 1,
            ];
        } elseif ($type === 'dispatch') {
            $this->dispatchForm = [
                'category' => 'Public Service',
                'date_label' => now()->format('F j, Y'),
                'read_time' => '3 min read',
                'title' => '',
                'image' => 'assets/images/shugaba/photos/presidential-congratulations-2026.jpg',
                'fit' => 'center',
                'excerpt' => '',
                'body' => '',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => (int) Dispatch::query()->max('sort_order') + 1,
            ];
        } elseif ($type === 'award') {
            $this->awardForm = [
                'category' => 'Humanitarian Award',
                'year_label' => (string) now()->year,
                'title' => '',
                'issuer' => '',
                'image' => 'assets/images/shugaba/awards/presidential-commendation.svg',
                'citation' => '',
                'is_published' => true,
                'sort_order' => (int) Award::query()->max('sort_order') + 1,
            ];
        } elseif ($type === 'gallery') {
            $this->galleryForm = [
                'category' => 'executive',
                'location' => 'Abuja, FCT',
                'title' => '',
                'caption' => '',
                'image' => 'assets/images/shugaba/photos/hero-cp-uniform-hd.jpg',
                'fit' => 'top',
                'is_published' => true,
                'sort_order' => (int) GalleryItem::query()->max('sort_order') + 1,
            ];
        }

        $this->drawerOpen = true;
    }

    public function openEdit(string $type, int $id): void
    {
        $this->drawerType = $type;
        $this->editingId = $id;
        $this->photoUpload = null;
        $this->resetValidation();

        if ($type === 'initiative') {
            $item = Initiative::query()->findOrFail($id);
            $this->initiativeForm = $item->only([
                'category', 'location', 'title', 'impact', 'image', 'fit', 'summary', 'details', 'is_featured', 'is_published', 'sort_order',
            ]);
        } elseif ($type === 'dispatch') {
            $item = Dispatch::query()->findOrFail($id);
            $this->dispatchForm = $item->only([
                'category', 'date_label', 'read_time', 'title', 'image', 'fit', 'excerpt', 'body', 'is_featured', 'is_published', 'sort_order',
            ]);
        } elseif ($type === 'award') {
            $item = Award::query()->findOrFail($id);
            $this->awardForm = $item->only([
                'category', 'year_label', 'title', 'issuer', 'image', 'citation', 'is_published', 'sort_order',
            ]);
        } elseif ($type === 'gallery') {
            $item = GalleryItem::query()->findOrFail($id);
            $this->galleryForm = $item->only([
                'category', 'location', 'title', 'caption', 'image', 'fit', 'is_published', 'sort_order',
            ]);
        }

        $this->drawerOpen = true;
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen = false;
        $this->editingId = null;
        $this->photoUpload = null;
        $this->resetValidation();
    }

    /* =========================================================================
       CRUD SAVES
    ========================================================================= */
    public function saveInitiative(): void
    {
        $this->validate([
            'initiativeForm.category' => ['required', 'in:education,infrastructure,youth,security'],
            'initiativeForm.title' => ['required', 'string', 'max:200'],
            'initiativeForm.location' => ['required', 'string', 'max:120'],
            'initiativeForm.impact' => ['required', 'string', 'max:200'],
            'initiativeForm.summary' => ['required', 'string', 'max:600'],
            'initiativeForm.details' => ['required', 'string', 'max:4000'],
            'initiativeForm.fit' => ['required', 'in:top,center,contain'],
            'photoUpload' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($this->photoUpload) {
            $this->initiativeForm['image'] = $this->storePublicImage($this->photoUpload, 'initiative');
        }

        $labels = [
            'education' => 'Education',
            'infrastructure' => 'Infrastructure',
            'youth' => 'Youth & Careers',
            'security' => 'Security & Peace',
        ];

        $payload = array_merge($this->initiativeForm, [
            'category_label' => $labels[$this->initiativeForm['category']] ?? 'Community',
        ]);

        if ($this->editingId) {
            Initiative::query()->findOrFail($this->editingId)->update($payload);
            $this->flashToast('Initiative updated and synced to the public website.');
        } else {
            Initiative::query()->create($payload);
            $this->flashToast('New initiative published to the website.');
        }

        $this->closeDrawer();
    }

    public function saveDispatch(): void
    {
        $this->validate([
            'dispatchForm.category' => ['required', 'string', 'max:80'],
            'dispatchForm.date_label' => ['required', 'string', 'max:120'],
            'dispatchForm.read_time' => ['required', 'string', 'max:40'],
            'dispatchForm.title' => ['required', 'string', 'max:220'],
            'dispatchForm.excerpt' => ['required', 'string', 'max:600'],
            'dispatchForm.body' => ['required', 'string', 'max:10000'],
            'dispatchForm.fit' => ['required', 'in:top,center,contain'],
            'photoUpload' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($this->photoUpload) {
            $this->dispatchForm['image'] = $this->storePublicImage($this->photoUpload, 'dispatch');
        }

        if ($this->editingId) {
            Dispatch::query()->findOrFail($this->editingId)->update($this->dispatchForm);
            $this->flashToast('Bulletin dispatch updated live.');
        } else {
            Dispatch::query()->create($this->dispatchForm);
            $this->flashToast('New bulletin dispatch published.');
        }

        $this->closeDrawer();
    }

    public function saveAward(): void
    {
        $this->validate([
            'awardForm.category' => ['required', 'string', 'max:80'],
            'awardForm.year_label' => ['required', 'string', 'max:40'],
            'awardForm.title' => ['required', 'string', 'max:220'],
            'awardForm.issuer' => ['required', 'string', 'max:200'],
            'awardForm.citation' => ['required', 'string', 'max:2000'],
            'photoUpload' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($this->photoUpload) {
            $this->awardForm['image'] = $this->storePublicImage($this->photoUpload, 'award');
        }

        if ($this->editingId) {
            Award::query()->findOrFail($this->editingId)->update($this->awardForm);
            $this->flashToast('Award record updated.');
        } else {
            Award::query()->create($this->awardForm);
            $this->flashToast('New award added to the homepage showcase.');
        }

        $this->closeDrawer();
    }

    public function saveGallery(): void
    {
        $this->validate([
            'galleryForm.category' => ['required', 'in:executive,community,education'],
            'galleryForm.location' => ['required', 'string', 'max:120'],
            'galleryForm.title' => ['required', 'string', 'max:200'],
            'galleryForm.caption' => ['required', 'string', 'max:1000'],
            'galleryForm.fit' => ['required', 'in:top,center,contain'],
            'photoUpload' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($this->photoUpload) {
            $this->galleryForm['image'] = $this->storePublicImage($this->photoUpload, 'gallery');
        }

        $labels = [
            'executive' => 'Executive Service',
            'community' => 'Community Outreach',
            'education' => 'Education & Youth',
        ];

        $payload = array_merge($this->galleryForm, [
            'category_label' => $labels[$this->galleryForm['category']] ?? 'Executive Service',
        ]);

        if ($this->editingId) {
            GalleryItem::query()->findOrFail($this->editingId)->update($payload);
            $this->flashToast('Gallery moment updated.');
        } else {
            GalleryItem::query()->create($payload);
            $this->flashToast('New photo added to the Visual Journey gallery.');
        }

        $this->closeDrawer();
    }

    /* =========================================================================
       QUICK TOGGLES & DELETES
    ========================================================================= */
    public function togglePublish(string $type, int $id): void
    {
        $model = match ($type) {
            'initiative' => Initiative::query()->findOrFail($id),
            'dispatch' => Dispatch::query()->findOrFail($id),
            'award' => Award::query()->findOrFail($id),
            'gallery' => GalleryItem::query()->findOrFail($id),
        };

        $model->update(['is_published' => ! $model->is_published]);
        $this->flashToast($model->is_published ? 'Item is now live on the website.' : 'Item moved to draft (hidden from public).');
    }

    public function toggleFeatured(string $type, int $id): void
    {
        $model = match ($type) {
            'initiative' => Initiative::query()->findOrFail($id),
            'dispatch' => Dispatch::query()->findOrFail($id),
        };

        $model->update(['is_featured' => ! $model->is_featured]);
        $this->flashToast($model->is_featured ? 'Featured on the homepage.' : 'Removed from homepage spotlight.');
    }

    public function deleteItem(string $type, int $id): void
    {
        match ($type) {
            'initiative' => Initiative::query()->findOrFail($id)->delete(),
            'dispatch' => Dispatch::query()->findOrFail($id)->delete(),
            'award' => Award::query()->findOrFail($id)->delete(),
            'gallery' => GalleryItem::query()->findOrFail($id)->delete(),
        };

        $this->flashToast('Item deleted permanently.');
    }

    /* =========================================================================
       CORRESPONDENCE INBOX
    ========================================================================= */
    public function selectMessage(int $id): void
    {
        $this->selectedMessageId = $id;
        $msg = ContactMessage::query()->find($id);
        if ($msg && ! $msg->is_read) {
            $msg->update(['is_read' => true]);
        }
    }

    public function toggleMessageRead(int $id): void
    {
        $msg = ContactMessage::query()->findOrFail($id);
        $msg->update(['is_read' => ! $msg->is_read]);
        $this->flashToast($msg->is_read ? 'Marked as read.' : 'Marked as unread.');
    }

    public function deleteMessage(int $id): void
    {
        ContactMessage::query()->findOrFail($id)->delete();
        if ($this->selectedMessageId === $id) {
            $this->selectedMessageId = ContactMessage::query()->latest()->value('id');
        }
        $this->flashToast('Correspondence deleted.');
    }

    /* =========================================================================
       ADMIN ACCOUNT & PASSWORD
    ========================================================================= */
    public function saveProfile(): void
    {
        $user = Auth::user();
        $this->validate([
            'profileName' => ['required', 'string', 'max:120'],
            'profileEmail' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
        ]);

        $user->update([
            'name' => $this->profileName,
            'email' => $this->profileEmail,
        ]);

        $this->flashToast('Admin profile updated.');
    }

    public function updatePassword(): void
    {
        $user = Auth::user();
        $this->validate([
            'currentPassword' => ['required', 'string'],
            'newPassword' => ['required', 'string', 'min:8', 'same:newPasswordConfirmation'],
        ]);

        if (! Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', 'Your current password is incorrect.');
            return;
        }

        $user->update(['password' => Hash::make($this->newPassword)]);
        $this->reset(['currentPassword', 'newPassword', 'newPasswordConfirmation']);
        $this->flashToast('Password changed successfully.');
    }

    public function render()
    {
        $q = trim($this->search);

        $initiatives = Initiative::query()
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%")->orWhere('location', 'like', "%{$q}%"))
            ->orderBy('sort_order')->orderByDesc('id')->get();

        $dispatches = Dispatch::query()
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%")->orWhere('category', 'like', "%{$q}%"))
            ->orderBy('sort_order')->orderByDesc('id')->get();

        $awards = Award::query()
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%")->orWhere('issuer', 'like', "%{$q}%"))
            ->orderBy('sort_order')->orderByDesc('id')->get();

        $galleryItems = GalleryItem::query()
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%")->orWhere('location', 'like', "%{$q}%"))
            ->orderBy('sort_order')->orderByDesc('id')->get();

        $messages = ContactMessage::query()
            ->when($this->inboxFilter === 'unread', fn ($query) => $query->where('is_read', false))
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->orWhere('message', 'like', "%{$q}%"))
            ->latest()->get();

        $selectedMessage = $this->selectedMessageId
            ? ContactMessage::query()->find($this->selectedMessageId)
            : $messages->first();

        $stats = [
            'initiatives_total' => Initiative::query()->count(),
            'initiatives_live' => Initiative::query()->where('is_published', true)->count(),
            'dispatches_total' => Dispatch::query()->count(),
            'dispatches_live' => Dispatch::query()->where('is_published', true)->count(),
            'awards_total' => Award::query()->count(),
            'gallery_total' => GalleryItem::query()->count(),
            'messages_total' => ContactMessage::query()->count(),
            'messages_unread' => ContactMessage::query()->where('is_read', false)->count(),
        ];

        return view('livewire.admin.command-center', [
            'initiatives' => $initiatives,
            'dispatches' => $dispatches,
            'awards' => $awards,
            'galleryItems' => $galleryItems,
            'messages' => $messages,
            'selectedMessage' => $selectedMessage,
            'stats' => $stats,
        ])->layout('layouts.admin', [
            'title' => 'Executive Command Center — Office of CP Usman Musa Shugaba',
        ]);
    }
}

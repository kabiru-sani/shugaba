<?php

namespace App\Livewire\Guest;

use App\Support\SeoSchema;
use Livewire\Component;

class AboutComponent extends Component
{
    public function render()
    {
        return view('livewire.guest.about-component')->layout('layouts.guest', [
            'title' => 'Biography — CP Usman Musa Shugaba | Policing Career, Peacekeeping & Family',
            'description' => 'Official biography of Commissioner of Police Usman Musa Shugaba: early life in Kaduna South, Police Academy Wudil, UN peacekeeping in Liberia, MOPOL Lagos, JTF, STF Jos, ADC roles, CPSO to the President, and personal life.',
            'keywords' => 'Usman Musa Shugaba biography, CP Shugaba early life, Unguwan Muazu Kaduna South, Nigeria Police Academy Wudil, ADC Aisha Buhari, ADC IGP Muhammad Dahiru Abubakar, CPSO Bola Tinubu',
            'canonical' => route('about'),
            'ogType' => 'profile',
            'ogImage' => asset('assets/images/shugaba/photos/traditional-portrait-white.jpg'),
            'ogImageAlt' => 'Portrait of CP Usman Musa Shugaba in Traditional Attire',
            'jsonLd' => [
                SeoSchema::person(),
                SeoSchema::breadcrumbs([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Biography', 'url' => route('about')],
                ]),
            ],
        ]);
    }
}

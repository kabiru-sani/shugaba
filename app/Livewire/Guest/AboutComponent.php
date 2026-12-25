<?php

namespace App\Livewire\Guest;

use Livewire\Component;

class AboutComponent extends Component
{
    public function render()
    {
        return view('livewire.guest.about-component')->layout('layouts.guest', [
            'title' => 'Biography — CP Usman Musa Shugaba',
            'description' => 'The biography, academic foundations, policing career, international peacekeeping record, and executive leadership of Commissioner of Police Usman Musa Shugaba.',
        ]);
    }
}

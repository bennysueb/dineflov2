<?php

namespace App\Livewire\Public;

use App\Settings\GeneralSettings;
use Livewire\Component;

class FeaturesPage extends Component
{
    public function render(GeneralSettings $settings)
    {
        return view('livewire.public.features', [
            'settings' => $settings,
        ])->layout('components.layouts.app');
    }
}

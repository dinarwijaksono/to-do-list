<?php

namespace App\Livewire\Component;

use Livewire\Component;

class AlertSuccess extends Component
{
    public $open = false;

    public $message;

    public function getListeners()
    {
        return [
            'do-open' => 'doOpen',
            'do-close' => 'doClose'
        ];
    }

    public function doOpen($message)
    {
        $this->message = $message;
        $this->open = true;
    }

    public function doClose()
    {
        $this->message = '';
        $this->open = false;
    }

    public function render()
    {
        return view('livewire.component.alert-success');
    }
}

<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Log;
use Livewire\Component;

class ShowPassword extends Component
{
   public $show = false;

   public function passwordDisplay()
   {
       $this->show = !$this->show;
       Log::info('lw', ['mess' => $this->show]);
   }


    public function render()
    {
        return view('livewire.show-password');
    }
}

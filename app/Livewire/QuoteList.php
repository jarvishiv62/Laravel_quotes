<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Quote;

class QuoteList extends Component
{
    public  function render()
    {
        return view('livewire.quote-list', [
            'quotes' => Quote::latest()->get(),
        ]);
    }
}
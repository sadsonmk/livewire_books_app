<?php

namespace App\Livewire;

use App\Models\Book;
use Livewire\Component;

class BookItem extends Component
{
    public Book $book;
    
    public function mount(Book $book) {
        $this->book = $book;
    }
    public function render()
    {
        return view('livewire.book-item');
    }
}

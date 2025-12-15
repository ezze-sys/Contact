<?php
use Illuminate\Support\Facades\Route;
use App\Livewire\Contactindex;

Route::get('/contacts',
        Contactindex::class);
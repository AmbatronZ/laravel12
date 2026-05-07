<?php

use Illuminate\Support\Facades\Route;
use App\Models\TermCondition;

Route::get('/terms', function () {

    return TermCondition::where('is_active', true)
        ->latest()
        ->get();

});
<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class FoodSafetyController extends Controller
{
    /**
     * Feature 13: Public food safety guidelines, handling checklist, and temperature standards.
     */
    public function guidelines(): View
    {
        return view('food-safety.guidelines');
    }
}

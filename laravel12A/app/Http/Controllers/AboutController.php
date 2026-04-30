<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $profile = [
            'name'     => 'RenovaSIMS',
            'degree'   => 'Home Renovation Simulation & Cost Estimation',
            'location' => 'Lamongan, East Java, Indonesia',
            'bio'      => 'We help you simulate the look of your dream home with material cost estimates and up to 90% accuracy. Visualize your ideal living space before breaking ground.',
            'avatar'   => null,
            'email'    => 'hello@renovasims.id',
            'github'   => 'https://github.com/renovasims',
            'linkedin' => 'https://linkedin.com/company/renovasims',
            'portfolio'=> null,
        ];

        $interests = [
            ['icon' => '🏠', 'title' => 'Home Appearance Simulation', 'desc' => 'Visualize the interior and exterior design of your dream home in real-time before renovation begins.'],
            ['icon' => '💰', 'title' => 'Accurate Cost Estimation',   'desc' => 'Get building material cost estimates with 90% accuracy based on current market prices.'],
            ['icon' => '📱', 'title' => 'Mobile Application',         'desc' => 'Access simulations anytime, anywhere through a lightweight and intuitive mobile app.'],
            ['icon' => '📐', 'title' => 'Floor Plan & Layout',        'desc' => 'Interactively design room layouts and see the results instantly in a 3D view.'],
        ];

        $custom_about = "RenovaSIMS is a technology-based home renovation simulation platform designed to help anyone plan their ideal living space with ease. With modern rendering technology and a continuously updated building material price database, we deliver an accurate, simple, and enjoyable renovation planning experience — right from the palm of your hand.";

        // Ambil partner aktif dari database
        $partners = Partner::active()->get();

        return view('about', compact('profile', 'interests', 'custom_about', 'partners'));
    }
}
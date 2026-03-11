<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $profile = [
            'name'     => 'AmbatronZ Studio',
            'degree'   => 'Game Developer and Mobile Apps Developer ',
            'location' => 'Lamongan, East Java, Indonesia',
            'bio'      => '"We provide happiness to our family member, to inspire people, and build a better world to live in"',
            'avatar'   => null, 
            'email'    => 'aldinomaytatap@email.com',     
            'github'   => 'https://github.com/ambatronz', 
            'linkedin' => 'https://linkedin.com/in/aldinomaytataprandila', 
            'portfolio'=> null, // ← isi URL portfolio jika ada
        ];

        $skills = [
            'Programming' => ['PHP', 'GDScript', 'C++', 'Java', 'Dart'],
            'Web Dev'     => ['Laravel', 'React', 'Vite'],
            'Game Dev'    => ['Unity', 'Godot Engine', 'GDScript & C Sharp / C# (Game Logic)'],
            'Tools'       => ['Git','Flutter', 'VS Code', 'MySQL', 'Canva'],
        ];

        $interests = [
            [
                'icon'  => '🎮',
                'title' => 'Game Development',
                'desc'  => 'Building interactive experiences through game mechanics, storytelling, and design.',
            ],
            [
                'icon'  => '📱',
                'title' => 'App Development',
                'desc'  => 'Crafting mobile and web applications that solve real-world problems.',
            ],
            [
                'icon'  => '🌐',
                'title' => 'Web Designer',
                'desc'  => 'Exploring and make websites',
            ],
            [
                'icon'  => '🎨',
                'title' => 'Art Design',
                'desc'  => 'Deep-diving into classical to modern Art Design and ilustrator',
            ],
        ];

        // Tambahan: section "About Me" bebas yang bisa kamu isi sendiri
        $custom_about = " Kami adalah studio indie yang berfokus pada pembuatan aplikasi mobile dan game mobile untuk menyebarkan kebahagiaan dan mudahkan kehidupan, anggap saja begitu. ";
        return view('about', compact('profile', 'skills', 'interests', 'custom_about'));
    }
}
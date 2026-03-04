<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $profile = [
            'name'     => 'Aldino Maytata Prandila',
            'degree'   => 'D3 – Informatics Engineering',
            'location' => 'Lamongan, East Java, Indonesia',
            'bio'      => 'Informatics engineering student with an interest in game development and app development, and has a hobby of studying novel classical literature and western philosophy from the classical-modern era.',
            'avatar'   => null, 
            'email'    => 'aldinomaytatap@email.com',     
            'github'   => 'https://github.com/ambatronz', 
            'linkedin' => 'https://linkedin.com/in/aldinomaytataprandila', 
            'portfolio'=> null, // ← isi URL portfolio jika ada
        ];

        $skills = [
            'Programming' => ['PHP', 'GDScript', 'C++', 'Java'],
            'Web Dev'     => ['Laravel', 'React', 'Vite', 'HTML/CSS'],
            'Game Dev'    => ['Unity', 'Godot Engine', 'GDScript (Game Logic)'],
            'Tools'       => ['Git', 'VS Code', 'MySQL', 'Canva'],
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
                'icon'  => '📚',
                'title' => 'Novel Author',
                'desc'  => 'Exploring novels from Fantasy to History and hope can make my own novel with huge worldbuild',
            ],
            [
                'icon'  => '🧠',
                'title' => 'Western Philosophy',
                'desc'  => 'Deep-diving into classical to modern Western thought — Franz Kafka, Nietzsche, Camus, and beyond.',
            ],
        ];

        // Tambahan: section "About Me" bebas yang bisa kamu isi sendiri
        $custom_about = "          My name is Aldino Maytata Prandila, and I'm a student at the Surabaya State Electronics Polytechnic, majoring in informatics engineering. I enjoy playing games, exercising, and drawing. I have a strong interest in gaming and aspire to become a game developer.";
        return view('about', compact('profile', 'skills', 'interests', 'custom_about'));
    }
}
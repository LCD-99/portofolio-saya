<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $services = [
            [
                'title' => 'Full Stack Developer',
                'icon' => 'pencil-ruler',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse dapibus nisl nunc, at congue massa elementum non.'
            ],
            [
                'title' => 'Mobile App Design',
                'icon' => 'mobile-alt',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse dapibus nisl nunc, at congue massa elementum non.'
            ],
            [
                'title' => 'Software Engineer',
                'icon' => 'paint-brush',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse dapibus nisl nunc, at congue massa elementum non.'
            ]
        ];

        $portfolio_items = [
            ['title' => 'Project 1', 'category' => 'UI Design'],
            ['title' => 'Project 2', 'category' => 'Mobile App'],
            ['title' => 'Project 3', 'category' => 'Branding'],
            ['title' => 'Project 4', 'category' => 'UI Design'],
        ];

        return view('home', compact('services', 'portfolio_items'));
    }
}

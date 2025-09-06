@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="bg-white p-6 rounded shadow text-center">
    <h1 class="text-3xl font-bold mb-4">Hi, I'm Nur'Azim Zahurin</h1>
    <p class="text-lg mb-6">
        Senior Software Engineer with strong experience in the FinTech industry, specializing in 
        <strong>payment gateways</strong>, <strong>backend systems</strong>, and <strong>scalable web applications</strong>.  
        I enjoy building clean, efficient, and reliable software solutions using modern web technologies.
    </p>

    <div class="mb-6">
        <a href="{{ route('about') }}" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">Learn More About Me</a>
    </div>

    <h2 class="text-xl font-semibold mb-4">Skills Snapshot</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
        <div class="p-3 bg-gray-100 rounded">PHP / Laravel / Lumen</div>
        <div class="p-3 bg-gray-100 rounded">JavaScript / jQuery / Vue.js</div>
        <div class="p-3 bg-gray-100 rounded">MySQL / CouchDB / MongoDB</div>
        <div class="p-3 bg-gray-100 rounded">Docker / Git / DevOps</div>
    </div>

    <h2 class="text-xl font-semibold mt-8 mb-4">Contact</h2>
    <p class="mb-2">Let's connect:</p>
    <ul class="list-none space-y-1">
        <li><strong>Email:</strong> <a href="mailto:nurazimzahurin@gmail.com" class="text-blue-600 underline">nurazimzahurin@gmail.com</a></li>
        <li><strong>Linkedin:</strong> <a href="https://www.linkedin.com/in/nur-azim-zahurin-41ab34218" target="_blank" class="text-blue-600 underline">www.linkedin.com/in/nur-azim-zahurin-41ab34218</a></li>
        <li><strong>GitHub:</strong> <a href="https://github.com/nurazimzahurin" target="_blank" class="text-blue-600 underline">github.com/nurazimzahurin</a></li>
    </ul>
</div>
@endsection

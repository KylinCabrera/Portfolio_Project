@extends('layouts.app')

@section('content')

<section id="about" class="pt-32 pb-20 px-6 max-w-5xl mx-auto">
    <div class="flex flex-col md:flex-row items-center gap-12 text-gray-900 dark:text-white">
        <div class="relative w-64 h-64 md:w-80 md:h-80 flex-shrink-0 group cursor-pointer">
            <img src="{{ asset($profile->profile_image) }}" class="absolute inset-0 rounded-2xl shadow-xl object-cover w-full h-full border-4 border-white dark:border-slate-700 transition-opacity duration-500 group-hover:opacity-0">
            <img src="{{ asset($profile->hover_image) }}" class="absolute inset-0 rounded-2xl shadow-xl object-cover w-full h-full border-4 border-blue-400 transition-opacity duration-500 opacity-0 group-hover:opacity-100 scale-105">
        </div>
        <div class="flex-1">
            <h1 class="text-5xl font-extrabold mb-6">{{ $profile->title }}</h1>
            <p class="text-xl text-gray-600 dark:text-gray-300 leading-relaxed">{{ $profile->description }}</p>
        </div>
    </div>
</section>

<section id="education" class="pt-32 pb-10 px-6 max-w-5xl mx-auto">
    <h2 class="text-3xl font-bold mb-8 text-gray-900 dark:text-white">Education</h2>
    <div class="grid gap-6">
        @foreach($education as $edu)
        <div class="p-6 bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-xl shadow-sm">
            <h3 class="text-xl font-bold dark:text-white">{{ $edu->institution }}</h3>
            <p class="text-blue-600 dark:text-blue-400 font-medium">{{ $edu->degree }}</p>
            <p class="text-gray-500 dark:text-gray-400">{{ $edu->major }} | {{ $edu->years }}</p>
        </div>
        @endforeach
    </div>
</section>

<section id="projects" class="py-20 px-6 max-w-5xl mx-auto">
    <h2 class="text-3xl font-bold mb-12 italic text-gray-400">// Projects</h2>
    <div class="grid md:grid-cols-2 gap-10">
        @foreach($projects as $project) {{-- Critical loop requirement --}}
        <div class="group border border-gray-200 dark:border-slate-700 rounded-xl overflow-hidden hover:shadow-lg transition bg-white dark:bg-slate-800">
            <div class="bg-gray-200 dark:bg-slate-700 h-64 overflow-hidden">
                <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-500">
            </div>
            <div class="p-6">
                <h3 class="font-bold text-xl mb-2 text-gray-900 dark:text-white">{{ $project->title }}</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4">{{ $project->description }}</p>
                <span class="text-xs font-mono bg-gray-100 dark:bg-gray-700 dark:text-blue-300 px-3 py-1 rounded-full uppercase tracking-wider">
                    {{ $project->tech }}
                </span>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section id="skills" class="py-20 px-6 max-w-5xl mx-auto">
    <h2 class="text-3xl font-bold mb-12 text-gray-900 dark:text-white">Technical Toolkit</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($skills as $skill)
        <div class="flex items-center p-4 bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg shadow-sm">
            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
            <span class="font-medium text-gray-800 dark:text-gray-200">{{ $skill->name }}</span>
        </div>
        @endforeach
    </div>
</section>

<section id="contact" class="py-20 px-6 max-w-5xl mx-auto">
    <div class="bg-gray-900 dark:bg-slate-800 p-12 rounded-3xl text-center shadow-2xl">
        <h2 class="text-3xl font-bold mb-6 text-white">Let's Connect</h2>
        <p class="mb-8 text-gray-400">Looking for a developer who understands both the web and game engines?</p>
        <a href="mailto:{{ $profile->email }}" 
           class="inline-block bg-blue-500 text-white px-10 py-4 rounded-full font-bold hover:bg-blue-400 transition-all">
            Email Me: {{ $profile->email }}
        </a>
    </div>
</section>

@endsection
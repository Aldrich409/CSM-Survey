<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }"
      x-init="$watch('darkMode', val => localStorage.setItem('theme', val ? 'dark' : 'light'))"
      x-bind:class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - CSM</title>
    @vite(['resources/css/app.css'])
    @livewireStyles
</head>
<body class="bg-cyan-100 dark:bg-slate-900 min-h-screen flex font-sans text-cyan-900 dark:text-slate-100 transition-colors duration-200">

    <aside class="w-64 bg-cyan-600 dark:bg-slate-950 text-white flex flex-col shadow-2xl h-screen sticky top-0 transition-colors duration-200">
        <div class="h-20 flex items-center bg-cyan-700 dark:bg-slate-900 justify-center border-b border-cyan-900/50 dark:border-slate-800 transition-colors duration-200">
            <h1 class="text-2xl font-black tracking-wider text-cyan-50">CSM<span class="text-cyan-400">ADMIN</span></h1>
        </div>

        <nav class="flex-1 mt-6 px-4 space-y-2 overflow-y-auto">
            
            <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'bg-cyan-800 dark:bg-slate-800 border-l-4 border-cyan-400 dark:border-cyan-400' : 'hover:bg-cyan-800/50 dark:hover:bg-slate-800/80 hover:border-l-4 hover:border-cyan-400/50 dark:hover:border-cyan-400/50 border-l-4 border-transparent' }} flex items-center px-4 py-3 rounded-r-md transition-all duration-200">
                <svg class="w-5 h-5 mr-3 text-cyan-200 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                </svg>
                <span class="font-medium">Dashboard</span>
            </a>

            <a href="/admin/departments" class="{{ request()->is('admin/departments') ? 'bg-cyan-800 dark:bg-slate-800 border-l-4 border-cyan-400 dark:border-cyan-400' : 'hover:bg-cyan-800/50 dark:hover:bg-slate-800/80 hover:border-l-4 hover:border-cyan-400/50 dark:hover:border-cyan-400/50 border-l-4 border-transparent' }} flex items-center px-4 py-3 rounded-r-md transition-all duration-200">
                <svg class="w-5 h-5 mr-3 text-cyan-200 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <span class="font-medium">Departments</span>
            </a>

            <a href="/admin/transactions" class="{{ request()->is('admin/transactions') ? 'bg-cyan-800 dark:bg-slate-800 border-l-4 border-cyan-400 dark:border-cyan-400' : 'hover:bg-cyan-800/50 dark:hover:bg-slate-800/80 hover:border-l-4 hover:border-cyan-400/50 dark:hover:border-cyan-400/50 border-l-4 border-transparent' }} flex items-center px-4 py-3 rounded-r-md transition-all duration-200">
                <svg class="w-5 h-5 mr-3 text-cyan-200 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                <span class="font-medium">Transaction/Services</span>
            </a>
        </nav>

        <div class="p-4 border-t border-cyan-700/50 dark:border-slate-800 transition-colors duration-200">
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-cyan-800 dark:bg-slate-900 hover:bg-red-600 dark:hover:bg-red-700 rounded text-sm font-semibold transition-colors text-white">
                    Log Out
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-cyan-50 dark:bg-slate-950 transition-colors duration-200">
        <header class="h-20 bg-white dark:bg-slate-900 shadow-sm dark:shadow-slate-800/50 flex items-center justify-between px-8 transition-colors duration-200">
            <h2 class="text-xl font-black text-cyan-700 dark:text-cyan-400">Admin Control Panel</h2>

            <button @click="darkMode = !darkMode" class="p-2 rounded-full hover:bg-cyan-50 dark:hover:bg-slate-800 text-cyan-600 dark:text-cyan-400 focus:outline-none transition-colors">
                <svg x-show="darkMode" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <svg x-show="!darkMode" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
            </button>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            {{ $slot }}
        </div>
    </main>

    @livewireScripts
</body>
</html>
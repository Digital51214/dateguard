<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DateGuard Admin - Premium Portal</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#f8fafc] flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">

    <div x-show="sidebarOpen" 
         x-cloak
         @click="sidebarOpen = false" 
         class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden transition-opacity duration-300">
    </div>

    <aside 
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-slate-300 flex flex-col shadow-2xl transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 shrink-0">
        
       <div class="p-8 flex items-center justify-between border-b border-slate-800/50 mb-4">
    <h2 class="text-white text-2xl font-bold tracking-tight flex items-center gap-3">
        <span class="bg-blue-600 p-2 rounded-xl text-white shadow-lg shadow-blue-600/20">DG</span>
        <span class="truncate">DateGuard</span>
    </h2>
    
    <button @click="sidebarOpen = false" 
            class="lg:hidden p-2 -mr-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition-all"
            aria-label="Close Sidebar">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
</div>

        <nav class="flex-1 px-4 space-y-2 overflow-y-auto custom-scrollbar">
          <a href="{{ route('admin.stats') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl hover:bg-slate-800 hover:text-white transition-all {{ request()->routeIs('admin.stats') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/20' : '' }}">
        <span class="text-lg"></span> Analytics Overview
    </a>
            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl hover:bg-slate-800 hover:text-white transition-all {{ request()->routeIs('admin.users') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/20' : '' }}">
                <span class="text-lg"></span> Manage Users
            </a>
            
            <a href="{{ route('admin.messages') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl hover:bg-slate-800 hover:text-white transition-all {{ request()->routeIs('admin.messages') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/20' : '' }}">
                <span class="text-lg"></span> Support Messages
            </a>
            <a href="{{ route('admin.items') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl hover:bg-slate-800 hover:text-white transition-all {{ request()->routeIs('admin.items') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/20' : '' }}">
                <span class="text-lg"></span> All Items
            </a>
            <a href="{{ route('admin.notifications') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl hover:bg-slate-800 hover:text-white transition-all {{ request()->routeIs('admin.notifications') ? 'bg-blue-600 text-white shadow-xl shadow-blue-600/20' : '' }}">
                <span class="text-lg"></span> Broadcaster
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800/50">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-red-400 hover:bg-red-500/10 rounded-xl transition-all font-semibold text-sm">
                    <span class="text-lg"></span> Logout Session
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
        
        <header class="h-20 bg-white/80 backdrop-blur-xl border-b border-slate-200 sticky top-0 z-30 flex items-center justify-between px-4 sm:px-6 lg:px-10 shrink-0">
            
            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                <button @click="sidebarOpen = true" 
                        class="p-2.5 rounded-xl bg-blue-50 text-blue-600 lg:hidden hover:bg-blue-100 border border-blue-100 transition-all shrink-0 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
                
                <h1 class="text-base sm:text-lg lg:text-xl font-bold text-slate-800 uppercase tracking-tight truncate">
                    @yield('page_title', 'Overview')
                </h1>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-slate-900 truncate max-w-[120px] leading-tight">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-[9px] text-blue-600 uppercase font-black tracking-widest mt-0.5">
                        Administrator
                    </p>
                </div>
                
                <div class="relative group cursor-pointer">
                    <div class="w-10 h-10 lg:w-11 lg:h-11 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white font-bold border-2 border-white shadow-lg shadow-blue-500/20 transition-transform group-hover:scale-105">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-green-500 border-2 border-white rounded-full shadow-sm"></span>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-10 custom-scrollbar">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </div>
    </main>

</body>
</html>
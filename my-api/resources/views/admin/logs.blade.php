@extends('layout.admin')
@section('page_title', 'Server System Logs')

@section('content')
<div class="bg-slate-900 rounded-[1.5rem] md:rounded-[2rem] overflow-hidden shadow-2xl border border-slate-800">
    <div class="p-5 border-b border-slate-800 flex justify-between items-center bg-slate-900/50">
        <div class="flex items-center gap-3">
            <div class="hidden sm:flex gap-1.5">
                <div class="w-2.5 h-2.5 rounded-full bg-red-500/80"></div>
                <div class="w-2.5 h-2.5 rounded-full bg-yellow-500/80"></div>
                <div class="w-2.5 h-2.5 rounded-full bg-green-500/80"></div>
            </div>
            <span class="text-slate-400 text-xs font-mono">system.log</span>
        </div>
        <button onclick="location.reload()" class="text-[10px] uppercase tracking-widest font-bold text-slate-500 hover:text-blue-400 transition-colors">
            Refresh
        </button>
    </div>

    <div class="p-6 font-mono text-xs md:text-sm bg-black/20 hide-scrollbar overflow-y-auto max-h-[700px]">
        @if(empty($logs))
            <p class="text-slate-600 italic text-center py-10">Terminal is empty...</p>
        @else
            <div class="space-y-3">
                @foreach($logs as $log)
                    <div class="flex flex-col sm:flex-row gap-2 border-l-2 {{ str_contains($log, 'ERROR') ? 'border-red-500/50' : 'border-blue-500/30' }} pl-4 pb-1">
                        <span class="text-slate-500 text-[10px] shrink-0 mt-1 uppercase">
                            {{ date('H:i:s') }}
                        </span>
                        
                        <span class="break-words whitespace-pre-wrap leading-relaxed {{ str_contains($log, 'ERROR') ? 'text-red-400' : 'text-slate-300' }}">
                            {{ $log }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<style>

    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .hide-scrollbar {
        -ms-overflow-style: none; 
        scrollbar-width: none; 
    }

    .break-words {
        word-break: break-word;
        overflow-wrap: break-word;
    }
</style>
@endsection
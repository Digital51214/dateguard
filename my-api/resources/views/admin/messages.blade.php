@extends('layout.admin')

@section('page_title', 'Support Tickets')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-2 gap-4 lg:gap-8">
    @foreach($messages as $msg)
    <div class="bg-white p-5 lg:p-8 rounded-[1.5rem] lg:rounded-[2.5rem] shadow-sm border border-slate-100 hover:shadow-xl hover:shadow-blue-500/5 transition-all relative overflow-hidden group">
        
        <div class="lg:absolute lg:top-0 lg:right-0 p-0 lg:p-6 mb-3 lg:mb-0">
            <span class="text-[9px] lg:text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 px-2.5 py-1 rounded-lg border border-slate-100 lg:border-0">
                {{ \Carbon\Carbon::parse($msg->created_at)->format('d M, Y') }}
            </span>
        </div>
        
        <div class="flex flex-col sm:flex-row items-start gap-4 lg:gap-6">
            <div class="w-12 h-12 lg:w-14 lg:h-14 bg-gradient-to-br from-blue-600 to-blue-700 text-white rounded-2xl flex items-center justify-center text-sm lg:text-base font-black shadow-lg shadow-blue-200 shrink-0 uppercase tracking-tighter">
                {{ substr($msg->full_name, 0, 1) }}{{ str_contains($msg->full_name, ' ') ? substr(explode(' ', $msg->full_name)[1], 0, 1) : '' }}
            </div>
            
            <div class="flex-1 min-w-0 w-full">
                <h3 class="text-base lg:text-lg font-black text-slate-800 leading-tight mb-1 group-hover:text-blue-600 transition-colors truncate">
                    {{ $msg->subject }}
                </h3>
                
                <div class="flex flex-col md:flex-row md:items-center gap-1 md:gap-2">
                    <p class="text-[11px] lg:text-xs font-bold text-slate-900 truncate">
                        {{ $msg->full_name }}
                    </p>
                    <span class="hidden md:inline text-slate-300">•</span>
                    <p class="text-[10px] lg:text-xs font-medium text-slate-500 truncate">
                        {{ $msg->email }}
                    </p>
                </div>
                
                <div class="mt-4 lg:mt-6 p-4 lg:p-6 bg-slate-50/80 rounded-2xl lg:rounded-3xl text-slate-600 text-xs lg:text-sm leading-relaxed italic border border-slate-100 relative group-hover:bg-white transition-colors break-words">
                    <span class="absolute -top-3 left-4 text-3xl text-slate-200 font-serif leading-none">“</span>
                    {{ $msg->message }}
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if(count($messages) == 0)
<div class="flex flex-col items-center justify-center py-32 text-center bg-white rounded-[2.5rem] border border-dashed border-slate-200">
    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-6">
        <span class="text-4xl opacity-40"></span>
    </div>
    <h3 class="text-xl font-black text-slate-800 tracking-tight">Inbox is Empty</h3>
    <p class="text-slate-500 text-sm mt-2 max-w-xs mx-auto">When users reach out for support, their tickets will be organized here.</p>
</div>
@endif
@endsection
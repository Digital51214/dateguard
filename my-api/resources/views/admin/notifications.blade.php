@extends('layout.admin')
@section('page_title', 'Broadcaster')

@section('content')
<div class="flex items-center justify-center min-h-[calc(100vh-200px)] px-4">
    <div class="w-full max-w-2xl bg-white p-6 md:p-10 lg:p-12 rounded-[2rem] md:rounded-[3rem] shadow-sm border border-slate-100 relative overflow-hidden">
        
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-50 rounded-full blur-3xl opacity-50"></div>

        <div class="mb-8 lg:mb-10 text-center sm:text-left relative z-10">
            <h2 class="text-2xl lg:text-3xl font-black text-slate-800 tracking-tight">Push Notification</h2>
            <p class="text-xs lg:text-sm text-slate-500 mt-2 font-medium">Send a message to all DateGuard app users instantly.</p>
        </div>

        <form action="{{ route('admin.sendNotification') }}" method="POST" class="space-y-6 lg:space-y-8 relative z-10">
            @csrf
            
            <div class="group">
                <label class="block text-[11px] lg:text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-1 group-focus-within:text-blue-600 transition-colors">Notification Title</label>
                <input type="text" name="title" 
                    class="w-full p-4 lg:p-5 bg-slate-50 border border-slate-100 rounded-2xl lg:rounded-[1.5rem] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all text-sm lg:text-base font-bold text-slate-700 placeholder:text-slate-300 shadow-inner" 
                    placeholder="e.g. System Update" required>
            </div>

            <div class="group">
                <label class="block text-[11px] lg:text-xs font-black text-slate-400 uppercase tracking-widest mb-3 ml-1 group-focus-within:text-blue-600 transition-colors">Message Body</label>
                <textarea name="message" rows="5" 
                    class="w-full p-4 lg:p-5 bg-slate-50 border border-slate-100 rounded-2xl lg:rounded-[1.5rem] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all text-sm lg:text-base font-medium text-slate-600 placeholder:text-slate-300 shadow-inner leading-relaxed" 
                    placeholder="Write your message here..." required></textarea>
            </div>
            
            <div class="pt-4">
                <button type="submit" class="w-full bg-blue-600 text-white p-4 lg:p-5 rounded-2xl lg:rounded-[1.5rem] font-black uppercase tracking-widest hover:bg-blue-700 shadow-xl shadow-blue-200 hover:shadow-blue-300/50 transition-all text-xs lg:text-sm flex items-center justify-center gap-3 active:scale-[0.98]">
                    <span class="text-lg"></span> Broadcast to All Users
                </button>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
    <div 
        x-data="{ show: true }" 
        x-init="setTimeout(() => show = false, 5000)" 
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform translate-y-10"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-500"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform translate-y-10"
        class="fixed bottom-6 left-1/2 -translate-x-1/2 md:left-auto md:right-8 md:translate-x-0 w-[92%] md:w-auto min-w-[300px] bg-slate-900 text-white px-6 py-4 rounded-[1.5rem] shadow-2xl z-[100] flex items-center gap-4 border border-slate-800"
    >
        <div class="w-10 h-10 bg-green-500/10 text-green-500 rounded-xl flex items-center justify-center shrink-0 border border-green-500/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <div class="flex flex-col min-w-0 pr-4">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-green-400 leading-none mb-1">Success</span>
            <span class="text-sm font-bold text-slate-100 truncate">{{ session('success') }}</span>
        </div>

        <button @click="show = false" class="ml-auto p-1 text-slate-500 hover:text-white transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
@endif
<div class="mt-12 w-full max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6 px-2">
            <div>
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Broadcast History</h3>
                <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold mt-1">Recently sent messages</p>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50">Sent Date</th>
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50">Notification Details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($notifications as $notif)
                            @php $data = json_decode($notif->data); @endphp
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="p-6">
                                    <span class="text-xs font-bold text-slate-500 block">{{ \Carbon\Carbon::parse($notif->created_at)->format('d M, Y') }}</span>
                                    <span class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($notif->created_at)->format('h:i A') }}</span>
                                </td>
                                <td class="p-6">
                                    <h4 class="text-sm font-black text-slate-800 mb-1">{{ $data->title ?? 'N/A' }}</h4>
                                    <p class="text-xs text-slate-500 line-clamp-1 italic">{{ $data->message ?? 'No content' }}</p>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="p-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <span class="text-2xl mb-2"></span>
                                        <p class="text-sm font-bold text-slate-400">No broadcast history found.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
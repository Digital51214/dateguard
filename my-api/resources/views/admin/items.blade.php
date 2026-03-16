@extends('layout.admin')
@section('page_title', 'Global Inventory')

@section('content')
<div class="bg-white rounded-[1.5rem] lg:rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-5 lg:p-8 border-b border-slate-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-lg lg:text-xl font-black text-slate-800 tracking-tight">All Tracked Items</h2>
            <p class="text-xs lg:text-sm text-slate-500">Monitor all expiry dates across the platform</p>
        </div>
        <div class="bg-slate-50 text-slate-500 px-4 py-2 rounded-xl text-[10px] lg:text-xs font-bold uppercase tracking-widest border border-slate-100">
            Total Items: {{ count($items) }}
        </div>
    </div>

    <div class="hidden md:block w-full overflow-hidden">
        <table class="w-full text-left table-fixed">
            <thead class="bg-slate-50/50 text-slate-400 text-[10px] lg:text-xs uppercase tracking-widest font-black">
                <tr>
                    <th class="w-1/3 px-8 py-5">Item Name</th>
                    <th class="w-1/4 px-8 py-5">Owner</th>
                    <th class="w-1/5 px-8 py-5">Expiry Date</th>
                    <th class="w-1/5 px-8 py-5 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($items as $item)
                <tr class="hover:bg-slate-50/30 transition-colors group">
                    <td class="px-8 py-6">
                        <p class="font-bold text-slate-800 text-sm lg:text-base truncate">{{ $item->item_name }}</p>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-slate-600 truncate">{{ $item->customer->full_name ?? 'Unknown' }}</span>
                            <span class="text-[10px] text-slate-400 truncate">{{ $item->customer->email ?? '' }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-6 text-xs lg:text-sm font-black text-slate-500 uppercase tracking-tighter">
                        {{ \Carbon\Carbon::parse($item->expiry_date)->format('d M, Y') }}
                    </td>
                    <td class="px-8 py-6 text-right">
                        @if(\Carbon\Carbon::parse($item->expiry_date)->isPast())
                            <span class="inline-block bg-red-50 text-red-500 px-3 py-1.5 rounded-lg text-[9px] lg:text-[10px] font-black uppercase tracking-widest border border-red-100 shadow-sm">EXPIRED</span>
                        @else
                            <span class="inline-block bg-green-50 text-green-500 px-3 py-1.5 rounded-lg text-[9px] lg:text-[10px] font-black uppercase tracking-widest border border-green-100 shadow-sm">ACTIVE</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="md:hidden divide-y divide-slate-100">
        @foreach($items as $item)
        <div class="p-5 flex flex-col gap-3">
            <div class="flex justify-between items-start gap-4">
                <div class="min-w-0">
                    <h3 class="font-black text-slate-900 text-base leading-tight truncate">{{ $item->name }}</h3>
                    <p class="text-[11px] text-slate-500 font-medium mt-1">Owner: {{ $item->customer->full_name ?? 'Unknown' }}</p>
                </div>
                @if(\Carbon\Carbon::parse($item->expiry_date)->isPast())
                    <span class="shrink-0 bg-red-100 text-red-600 px-2 py-1 rounded text-[9px] font-black uppercase border border-red-200">Expired</span>
                @else
                    <span class="shrink-0 bg-green-100 text-green-600 px-2 py-1 rounded text-[9px] font-black uppercase border border-green-200">Active</span>
                @endif
            </div>

            <div class="flex items-center justify-between bg-slate-50 p-3 rounded-xl border border-slate-100 mt-2">
                <div class="flex flex-col">
                    <span class="text-[9px] text-slate-400 font-black uppercase tracking-widest">Expires On</span>
                    <span class="text-xs font-bold text-slate-700">{{ \Carbon\Carbon::parse($item->expiry_date)->format('d M, Y') }}</span>
                </div>
                <div class="text-right">
                    <span class="text-[9px] text-slate-400 font-black uppercase tracking-widest">Time Left</span>
                    <span class="text-xs font-bold block {{ \Carbon\Carbon::parse($item->expiry_date)->isPast() ? 'text-red-500' : 'text-blue-500' }}">
                        {{ \Carbon\Carbon::parse($item->expiry_date)->diffForHumans() }}
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
   
    @media (min-width: 768px) {
        .table-fixed { table-layout: fixed; }
    }
</style>
@endsection
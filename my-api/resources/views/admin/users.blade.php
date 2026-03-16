@extends('layout.admin')

@section('page_title', 'User Directory')

@section('content')
<div class="bg-white rounded-[1.5rem] lg:rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-5 lg:p-8 border-b border-slate-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-lg lg:text-xl font-bold text-slate-800">Manage Customers</h2>
            <p class="text-xs lg:text-sm text-slate-500">View and manage all DateGuard app users</p>
        </div>
        <div class="bg-blue-50 text-blue-600 px-4 py-2 rounded-xl text-[10px] lg:text-xs font-bold uppercase tracking-wider shadow-sm">
            Total Users: {{ count($users) }}
        </div>
    </div>

    <div class="hidden md:block w-full overflow-hidden">
        <table class="w-full table-fixed text-left">
            <thead class="bg-slate-50/50 text-slate-400 text-[11px] uppercase tracking-[0.15em] font-black">
                <tr>
                    <th class="w-2/5 px-8 py-5">User Details</th>
                    <th class="w-1/5 px-8 py-5 text-center">Tier Status</th>
                    <th class="w-1/5 px-8 py-5 text-center">Items</th>
                    <th class="w-1/5 px-8 py-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($users as $user)
                <tr class="hover:bg-slate-50/20 transition-colors">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 flex items-center justify-center font-bold text-blue-600 border border-slate-200 shadow-sm">
                                {{ substr($user->full_name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-slate-800 text-sm truncate">{{ $user->full_name }}</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6 text-center">
                        <span class="inline-block px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-tighter {{ $user->is_pro ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                            {{ $user->is_pro ? 'PRO MEMBER' : 'FREE TIER' }}
                        </span>
                    </td>
                    <td class="px-8 py-6 text-center text-sm font-bold text-slate-700">
                        {{ $user->items_count ?? 0 }}
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex justify-end gap-3">
                             @if(!$user->is_pro)
                                <form action="{{ route('admin.makePro', $user->id) }}" method="POST">
                                    @csrf
                                    <button class="text-blue-600 font-bold text-[11px] uppercase tracking-wider hover:text-blue-800 hover:underline transition-all">Upgrade</button>
                                </form>
                             @endif
                             <form action="{{ route('admin.deleteUser', $user->id) }}" method="POST" onsubmit="return confirm('Remove user?')">
                                @csrf 
                                @method('DELETE')
                                <button class="text-red-400 font-bold text-[11px] uppercase tracking-wider hover:text-red-600 hover:underline transition-all">Remove</button>
                             </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="md:hidden divide-y divide-slate-100">
        @foreach($users as $user)
        <div class="p-5 flex flex-col gap-4">
            <div class="flex justify-between items-start">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-bold shadow-lg shadow-blue-200">
                        {{ substr($user->full_name, 0, 1) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-slate-900 leading-tight truncate">{{ $user->full_name }}</p>
                        <p class="text-[11px] text-slate-500 truncate">{{ $user->email }}</p>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-md text-[9px] font-black uppercase {{ $user->is_pro ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                    {{ $user->is_pro ? 'PRO' : 'FREE' }}
                </span>
            </div>
            
            <div class="flex items-center justify-between bg-slate-50 p-3 rounded-xl border border-slate-100">
                <span class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Storage Items</span>
                <span class="text-sm font-black text-slate-800">{{ $user->items_count ?? 0 }}</span>
            </div>

            <div class="flex gap-2">
                @if(!$user->is_pro)
                <form action="{{ route('admin.makePro', $user->id) }}" method="POST" class="flex-1">
                    @csrf
                    <button class="w-full py-3 bg-blue-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest shadow-md shadow-blue-200 hover:bg-blue-700 transition-all">Upgrade</button>
                </form>
                @endif
                <form action="{{ route('admin.deleteUser', $user->id) }}" method="POST" class="flex-1">
                    @csrf @method('DELETE')
                    <button class="w-full py-3 bg-white border border-red-100 text-red-500 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-50 transition-all">Remove</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
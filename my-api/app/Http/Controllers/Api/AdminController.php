<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Item;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Notifications\BroadcastMessage;
use Illuminate\Support\Facades\Notification;

class AdminController extends Controller {
    public function showLoginForm() {
    return view('admin.login');
}

public function login(Request $request) {
    $credentials = $request->only('email', 'password');

 
    if (Auth::attempt($credentials)) {
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.stats'); 
        }
        Auth::logout();
        return back()->with('error', 'You are not an admin');
    }

    return back()->with('error', 'Invalid Email');
}

public function itemsView() {
    $items = \App\Models\Item::with('customer')->latest()->get();
    return view('admin.items', compact('items'));
}


public function notificationsView() {
 
    $notifications = DB::table('notifications')
        ->select('data', 'created_at')
        ->latest()
        ->get()
        ->unique(function ($item) {
            return $item->data; 
        })
        ->take(10); 

    return view('admin.notifications', compact('notifications'));
}

public function sendNotification(Request $request) {
    $title = $request->title;
    $message = $request->message;

    $users = Customer::all();
    
   
    Notification::send($users, new BroadcastMessage($title, $message));

    return back()->with('success', 'Broadcast sent successfully!');
}

public function logout() {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('admin.login');
}
public function getGlobalStats() {
    $stats = [
        'total_users' => Customer::count(),
        'total_items' => Item::count(),
        'pro_users' => Customer::where('is_pro', true)->count(),
        'total_messages' => DB::table('contact_messages')->count(),
    ];
    
  
    $stats['free_users'] = $stats['total_users'] - $stats['pro_users'];

    $days = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->format('d M'));
    $userCounts = collect(range(6, 0))->map(fn($i) => Customer::whereDate('created_at', now()->subDays($i))->count());

    return view('admin.stats', compact('stats', 'days', 'userCounts'));
}

    public function getAllUsers() {
      
        return response()->json(Customer::withCount('items')->get());
    }

    public function getMessages() {
        return response()->json(DB::table('contact_messages')
            ->join('customers', 'contact_messages.customer_id', '=', 'customers.id')
            ->select('contact_messages.*', 'customers.full_name', 'customers.email')
            ->get());
    }

public function usersView() {
    $users = \App\Models\Customer::withCount('items')
                ->where('is_admin', false)
                ->get();
    
    return view('admin.users', compact('users'));
}

public function messagesView() {
    $messages = \DB::table('contact_messages')
        ->join('customers', 'contact_messages.customer_id', '=', 'customers.id')
        ->select('contact_messages.*', 'customers.full_name', 'customers.email')
        ->orderBy('created_at', 'desc')
        ->get();
    return view('admin.messages', compact('messages'));
}

public function makePro($id) {
    \App\Models\Customer::where('id', $id)->update(['is_pro' => true]);
    return back()->with('success', 'User upgraded to Pro!');
}

public function deleteUser($id) {
    \App\Models\Customer::where('id', $id)->delete();
    return back()->with('success', 'User deleted successfully!');
}
public function viewLogs() {
    $logPath = storage_path('logs/laravel.log');
    $logs = [];

    if (File::exists($logPath)) {
        $fileContent = File::get($logPath);
        $logs = array_reverse(explode("\n", trim($fileContent)));
        $logs = array_slice($logs, 0, 50);
    }

    return view('admin.logs', compact('logs'));
}
 public function getNotifications(Request $request) {
    
    $user = \App\Models\Customer::find($request->user_id);

    if (!$user) {
        return response()->json(['status' => 404, 'message' => 'User not found'], 404);
    }

    $notifications = $user->notifications()->latest()->get()->map(function($item) {
      
        $data = is_array($item->data) ? $item->data : json_decode($item->data, true);

        return [
            'id'      => $item->id,
            'title'   => $data['title'] ?? 'Notification',
            'message' => $data['message'] ?? '',
            'date'    => $item->created_at->format('d M Y, h:i A'),
            'is_read' => $item->read_at ? true : false
        ];
    });

    return response()->json([
        'status' => 200,
        'user_id' => $user->id,
        'data' => $notifications
    ], 200);
}

}
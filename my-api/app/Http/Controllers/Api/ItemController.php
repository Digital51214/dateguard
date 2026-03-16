<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller; 
use App\Models\Item;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Validator;
use App\Notifications\ExpiryReminder;
use Carbon\Carbon;

class ItemController extends Controller 
{

public function index(Request $request) {
    
    if (!$request->user_id) {
        return response()->json(['status' => 400, 'message' => 'User ID is required'], 400);
    }

    $items = \App\Models\Item::where('customer_id', $request->user_id)
        ->orderBy('id', 'desc') 
        ->get();

   
    $formattedItems = $items->map(function($item) {
        if ($item->expiry_date) {
            try {
                $expiry = \Carbon\Carbon::parse($item->expiry_date);
                $now = \Carbon\Carbon::now();

                $item->status_text = $expiry->diffForHumans(); 
                $item->days_left = (int) $now->diffInDays($expiry, false);
                $item->is_expired = $expiry->isPast();
            } catch (\Exception $e) {
          
                $item->status_text = "Invalid Date";
                $item->days_left = 0;
                $item->is_expired = false;
            }
        }
        return $item;
    });

    return response()->json([
        'status' => 200,
        'user_id' => $request->user_id,
        'total_items' => $formattedItems->count(),
        'data' => $formattedItems
    ], 200);
}
  public function store(Request $request) {
    $validator = Validator::make($request->all(), [
        'user_id'     => 'required|exists:customers,id',
        'item_name'   => 'required|string|max:255',
        'category'    => 'required|string', 
        'expiry_date' => 'required|date',
        'reminders'   => 'required|string', 
        'notes'       => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => 422, 'errors' => $validator->errors()], 422);
    }

    $user = \App\Models\Customer::find($request->user_id);
    
   
    if (!$user->is_pro && $user->items()->count() >= 10) {
        return response()->json(['status' => 403, 'message' => 'Limit reached! Upgrade to Pro.'], 403);
    }

 
    $item = $user->items()->create([
        'customer_id' => $request->user_id,
        'item_name'   => $request->item_name,
        'category'    => $request->category,
        'expiry_date' => $request->expiry_date,
        'reminders'   => $request->reminders, 
        'notes'       => $request->notes,
    ]);


    $user->notify(new \App\Notifications\ExpiryReminder($item));

    return response()->json([
        'status' => 201, 
        'message' => 'Item added successfully!', 
        'user_id' => $request->user_id,
        'data' => $item
    ], 201);
}
   
public function show(Request $request) {
    
    $item = Item::where('id', $request->id)
                ->where('customer_id', $request->user_id)
                ->first();

    if (!$item) {
        return response()->json([
            'status' => 404, 
            'message' => 'Item ID ' . $request->id . ' not found for User ' . $request->user_id
        ], 404);
    }

    $item->added_time = $item->created_at->diffForHumans();
    $item->status_text = \Carbon\Carbon::parse($item->expiry_date)->diffForHumans();

    return response()->json([
        'status' => 200, 
        'data' => $item
    ], 200);
}

public function update(Request $request) {
    $item = Item::where('id', $request->id)
                ->where('customer_id', $request->user_id)
                ->first();

    if (!$item) {
        return response()->json([
            'status' => 404, 
            'message' => 'Cannot update. Item not found.'
        ], 404);
    }

    $item->update($request->only(['item_name', 'category', 'expiry_date', 'reminders', 'notes']));
    
    return response()->json([
        'status' => 200, 
        'message' => 'Item updated successfully!', 
        'data' => $item
    ]);
}

 public function destroy(Request $request) {
    $item = Item::where('id', $request->id)
                ->where('customer_id', $request->user_id)
                ->first();

    if (!$item) {
        return response()->json([
            'status' => 404, 
            'message' => 'Cannot delete. Item not found.'
        ], 404);
    }

    $item->delete();

    return response()->json([
        'status' => 200, 
        'message' => 'Item deleted!',
        'item_id' => $request->id
    ]);
}

   public function expiredItems(Request $request) {
        $now = Carbon::now();
        $expired = Item::where('customer_id', $request->user_id)
            ->where('expiry_date', '<', $now) 
            ->orderBy('expiry_date', 'desc')
            ->get()
            ->map(function($item) {
                $expiry = Carbon::parse($item->expiry_date);
                $item->status_text = "Expired " . $expiry->diffForHumans();
                $item->is_expired = true;
                return $item;
            });

        return response()->json([
            'status' => 200, 
            'user_id' => $request->user_id,
            'total_expired' => $expired->count(), 
            'items' => $expired
        ], 200);
    }

public function getDashboardStats(Request $request) {
   
    $user = \App\Models\Customer::find($request->user_id);

    if (!$user) {
        return response()->json([
            'status' => 404,
            'message' => 'User not found'
        ], 404);
    }

    $today = now()->startOfDay();
    $weekEnd = now()->addDays(7)->endOfDay();
    $monthEnd = now()->addDays(30)->endOfDay();

    
    return response()->json([
        'status' => 200,
        'user_id' => $request->user_id,
        'data' => [
            'expired' => \DB::table('items')
                        ->where('customer_id', $request->user_id)
                        ->where('expiry_date', '<', $today)
                        ->count(),
            
            'due_this_week' => \DB::table('items')
                        ->where('customer_id', $request->user_id)
                        ->whereBetween('expiry_date', [$today, $weekEnd])
                        ->count(),
            
            'upcoming_30_days' => \DB::table('items')
                        ->where('customer_id', $request->user_id)
                        ->whereBetween('expiry_date', [$weekEnd->addSecond(), $monthEnd])
                        ->count(),
            
            'up_to_date' => \DB::table('items')
                        ->where('customer_id', $request->user_id)
                        ->where('expiry_date', '>', $monthEnd)
                        ->count(),
            
            'notifications_count' => $user->unreadNotifications()->count(),
        ]
    ]);
}

}
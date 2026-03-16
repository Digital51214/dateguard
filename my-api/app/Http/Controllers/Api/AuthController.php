<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
 public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email'     => 'required|email|unique:customers',
        'full_name' => 'required|string',
        'username'  => 'required|string|unique:customers',
        'password'  => 'required|min:8|confirmed',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $customer = Customer::create([
        'full_name' => $request->full_name,
        'username'  => $request->username,
        'email'     => $request->email,
        'password'  => Hash::make($request->password), 
        'confirm_password' => $request->password, 
    ]);
    
    $token = $customer->createToken('auth_token')->plainTextToken;

  
    return response()->json([
        'status'  => 201,
        'message' => 'User registered successfully',
        'token'   => $token,
        'user'    => [
            'id'          => $customer->id,
            'email'       => $customer->email,
            'full_name'   => $customer->full_name,
            'username'    => $customer->username,
            'profile_pic' => $customer->profile_pic ?? null,
            'is_pro'      => (bool) $customer->is_pro,
            'created_at'  => $customer->created_at,
            'updated_at'  => $customer->updated_at,
        ]
    ], 201);
}

 public function login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'username' => 'required|string',
        'password' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $customer = Customer::where('username', $request->username)->first();

    if (!$customer || !Hash::check($request->password, $customer->password)) {
        return response()->json(['message' => 'Invalid username or password'], 401);
    }

    $token = $customer->createToken('auth_token')->plainTextToken;

  
    return response()->json([
        'status'  => 200,
        'message' => 'Login successful',
        'token'   => $token,
        'user'    => [
            'id'          => $customer->id,
            'email'       => $customer->email,
            'full_name'   => $customer->full_name,
            'username'    => $customer->username,
            'profile_pic' => $customer->profile_pic,
            'is_pro'      => (bool) $customer->is_pro,
            'created_at'  => $customer->created_at,
            'updated_at'  => $customer->updated_at,
        ]
    ], 200);
}

   public function logout(Request $request) {

    $user = \App\Models\Customer::find($request->user_id);

    if ($user) {
    
        $user->tokens()->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Successfully logged out and tokens cleared.',
            'user_id' => $request->user_id
        ], 200);
    }

    return response()->json([
        'status' => 404,
        'message' => 'User not found.'
    ], 404);
}

public function getSettings(Request $request) {
    
 
    $user = \App\Models\Customer::find($request->user_id);

    if (!$user) {
        return response()->json([
            'status' => 404,
            'message' => 'User not found'
        ], 404);
    }

  
    return response()->json([
        'status' => 200,
        'message' => 'Settings fetched successfully',
        'data' => [
            'user' => [
                'full_name' => $user->full_name,
                'email'     => $user->email,
                'is_pro'    => (bool) $user->is_pro, 
            ],
            'subscription_type' => $user->is_pro ? 'Premium' : 'Free Plan',
            'preferences' => [
                'theme' => 'Light', 
                'notifications_enabled' => true,
            ]
        ]
    ], 200);
}
public function contactUs(Request $request) {
  
    $validator = Validator::make($request->all(), [
        'user_id' => 'required|exists:customers,id',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 422,
            'errors' => $validator->errors()
        ], 422);
    }

    
    $contact = \DB::table('contact_messages')->insert([
        'customer_id' => $request->user_id,
        'subject'     => $request->subject,
        'message'     => $request->message,
        'created_at'  => now(),
        'updated_at'  => now(),
    ]);

    return response()->json([
        'status' => 201,
        'message' => 'Your message has been sent to DateGuard support!',
        'user_id' => $request->user_id
    ], 201);
}

public function changePassword(Request $request) {
    $validator = Validator::make($request->all(), [
        'user_id'          => 'required|exists:customers,id', 
        'current_password' => 'required',
        'new_password'     => 'required|min:8|confirmed',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => 422, 'errors' => $validator->errors()], 422);
    }

   
    $user = \App\Models\Customer::find($request->user_id);

  
    if (!Hash::check($request->current_password, $user->password)) {
        return response()->json(['status' => 400, 'message' => 'Current password does not match'], 400);
    }


    $user->update([
        'password' => Hash::make($request->new_password),
        'confirm_password' => $request->new_password 
    ]);

    return response()->json([
        'status' => 200, 
        'message' => 'Password changed successfully!',
        'user_id' => $request->user_id
    ]);
}


public function sendOtp(Request $request) {
    
    $request->validate([
        'email' => 'required|email|exists:customers,email'
    ]);

    try {
        $user = Customer::where('email', $request->email)->first();
        $otp = rand(100000, 999999); 

        
        DB::table('password_reset_otps')->where('email', $request->email)->delete();
        DB::table('password_reset_otps')->insert([
            'email' => $request->email,
            'otp' => $otp,
            'created_at' => now()
        ]);

        
        Mail::raw("Your DateGuard password reset code is: $otp", function ($message) use ($request) {
            $message->to($request->email)->subject('Password Reset OTP');
        });

        return response()->json([
            'status' => 200, 
            'message' => 'OTP sent to your email successfully.',
            'user_id' => $user->id,
            'otp'=> $otp
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 500, 
            'message' => 'Email sending failed: ' . $e->getMessage()
        ], 500);
    }
}

public function resetPasswordWithOtp(Request $request) {
  
    $validator = Validator::make($request->all(), [
        'email'    => 'required|email|exists:customers,email',
        'otp'      => 'required|string',
        'password' => 'required|min:8|confirmed', 
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => 422, 'errors' => $validator->errors()], 422);
    }

    try {
      
        $record = DB::table('password_reset_otps')
                    ->where('email', $request->email)
                    ->where('otp', $request->otp)
                    ->first();

        if (!$record) {
            return response()->json(['status' => 400, 'message' => 'Invalid or expired OTP code.'], 400);
        }

       
        $user = Customer::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        
        
        if (\Illuminate\Support\Facades\Schema::hasColumn('customers', 'confirm_password')) {
            $user->confirm_password = $request->password;
        }
        
        $user->save();

        
        DB::table('password_reset_otps')->where('email', $request->email)->delete();

        return response()->json([
            'status' => 200, 
            'message' => 'Password has been reset successfully!',
            'user_id' => $user->id
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 500, 
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}
public function updateProfile(Request $request) {
 
    $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
    
        'user_id'     => 'required|exists:customers,id', 
        'full_name'   => 'nullable|string|max:255',
        'profile_pic' => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => 422, 'errors' => $validator->errors()], 422);
    }

    try {
      
        $user = \App\Models\Customer::find($request->user_id);

        if ($request->filled('profile_pic')) {
            $base64Image = $request->profile_pic;

            if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
                $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
                $extension = strtolower($type[1]); 

                if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                    return response()->json(['message' => 'Invalid image type.'], 422);
                }

                $base64Image = str_replace(' ', '+', $base64Image);
                $imageName = time() . '_' . $user->id . '.' . $extension;

                $directory = public_path('profile_pics/');
                if (!file_exists($directory)) {
                    mkdir($directory, 0777, true);
                }

                $path = $directory . $imageName;
                \Illuminate\Support\Facades\File::put($path, base64_decode($base64Image));

                if ($user->profile_pic && file_exists(public_path('profile_pics/' . $user->profile_pic))) {
                    @unlink(public_path('profile_pics/' . $user->profile_pic));
                }
                
                $user->profile_pic = $imageName;
            }
        }

        if ($request->has('full_name')) $user->full_name = $request->full_name;
    

        $user->save();

        return response()->json([
            'status' => 200,
            'message' => 'Profile updated successfully!',
            'user' => [
                'id'          => $user->id,
                'full_name'   => $user->full_name,
                'username'    => $user->username,
                'email'       => $user->email,
                'profile_pic' => $user->profile_pic ? url('profile_pics/' . $user->profile_pic) : null,
            ]
        ], 200);

    } catch (\Exception $e) {
        return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}

public function deleteAccount(Request $request) {
    $request->validate(['user_id' => 'required|exists:customers,id']);

    try {
        $user = \App\Models\Customer::find($request->user_id);

       
        if ($user->profile_pic) {
            $path = public_path('profile_pics/' . $user->profile_pic);
            if (file_exists($path)) {
                @unlink($path);
            }
        }

       
        if (method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }

        $user->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Account deleted successfully!'
        ], 200);

    } catch (\Exception $e) {
        return response()->json(['status' => 500, 'message' => $e->getMessage()], 500);
    }
}
public function deleteNotifications(Request $request) {
    $request->validate([
        'user_id' => 'required|exists:customers,id',
        'notification_id' => 'nullable' 
    ]);

    try {
 
        $query = \DB::table('notifications')
                    ->where('notifiable_id', $request->user_id)
                    ->where('notifiable_type', 'App\Models\Customer'); 

        if ($request->notification_id) {
            $query->where('id', $request->notification_id)->delete();
            $msg = "Notification deleted.";
        } else {
            $query->delete();
            $msg = "All notifications cleared.";
        }

        return response()->json([
            'status' => 200,
            'message' => $msg
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 500, 
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}
}
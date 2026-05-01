<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\GenericSystemNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class AdminNotificationController extends Controller
{
    public function broadcast(Request $request): JsonResponse
    {
        $data = $request->validate([
            'target' => 'required|in:all,unverified,vip,active_investors',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:app,email,both',
        ]);

        $query = User::query();

        switch ($data['target']) {
            case 'unverified':
                $query->where('kyc_status', '!=', 'verified');
                break;
            case 'vip':
                $query->where('is_vip', true);
                break;
            case 'active_investors':
                $query->whereHas('investments', function($q) {
                    $q->where('status', 'active');
                });
                break;
        }

        $users = $query->get();
        
        // Handle Email sending "real-time" (synchronously)
        if ($data['type'] === 'email' || $data['type'] === 'both') {
            foreach ($users as $user) {
                Mail::send([], [], function ($message) use ($user, $data) {
                    $message->to($user->email)
                        ->subject($data['title'])
                        ->setBody($data['message'], 'text/html');
                });
            }
        }

        // Handle App Notification
        if ($data['type'] === 'app' || $data['type'] === 'both') {
            Notification::send($users, new GenericSystemNotification($data['title'], $data['message']));
        }

        return response()->json([
            'message' => 'Broadcast successfully sent to ' . $users->count() . ' users via ' . $data['type'] . '.'
        ]);
    }

    public function sendToUser(Request $request, User $user): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:app,email,both'
        ]);

        // Handle Email sending "real-time" (synchronously)
        if ($data['type'] === 'email' || $data['type'] === 'both') {
            Mail::send([], [], function ($message) use ($user, $data) {
                $message->to($user->email)
                    ->subject($data['title'])
                    ->setBody($data['message'], 'text/html');
            });
        }

        // Handle App Notification
        if ($data['type'] === 'app' || $data['type'] === 'both') {
            $user->notify(new GenericSystemNotification($data['title'], $data['message']));
        }

        return response()->json([
            'success' => true,
            'message' => 'Communication sent successfully via ' . $data['type'] . '.'
        ]);
    }
}

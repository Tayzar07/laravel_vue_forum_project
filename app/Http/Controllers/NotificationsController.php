<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationsController extends Controller
{
    public function index(){
        $user = Auth::user();

        return response()->json([
            'allNotifications' => $user->notifications,           // All notifications (read + unread)
            'unreadNotifications' => $user->unreadNotifications,   // Only unread notifications
            'readNotifications' => $user->readNotifications,       // Only read notifications
            'unreadCount' => $user->unreadNotifications->count(),
            'totalCount' => $user->notifications->count(),
        ]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(){
        $user = Auth::user();
        $user->unreadNotifications->markAsRead();

        return response()->json([
            'status' => 'success',
            'message' => 'All notifications marked as read'
        ]);
    }

    /**
     * Mark a specific notification as read
     */
    public function markAsRead($id){
        $user = Auth::user();
        $notification = $user->notifications->find($id);

        if ($notification) {
            $notification->markAsRead();
            return response()->noContent();
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Notification not found'
        ], 404);
    }

    /**
     * Delete a specific notification
     */
    public function delete($id){
        $user = Auth::user();
        $notification = $user->notifications->find($id);

        if ($notification) {
            $notification->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Notification deleted'
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Notification not found'
        ], 404);
    }

    /**
     * Clear all notifications
     */
    public function clearAll(){
        $user = Auth::user();
        $user->notifications->each->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'All notifications cleared'
        ]);
    }
}

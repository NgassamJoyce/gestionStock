<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        return Notification::with('produit')->latest('dateNotification')->get();
    }

    public function markAsRead(string $id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['statut' => 'lue']);

        return $notification;
    }
}

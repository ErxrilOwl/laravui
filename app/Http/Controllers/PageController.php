<?php

namespace App\Http\Controllers;

use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PageController extends Controller
{
    public function home()
    {
        if (Auth::check()) {
            if (Auth::user()->role == 'admin' || Auth::user()->role == 'super_admin') {
                return redirect()->intended(route('dashboard', absolute: false));
            } else {
                return redirect()->intended(route('notification.index', absolute: false));
            }
        }
        return redirect()->route('login');
    }
}

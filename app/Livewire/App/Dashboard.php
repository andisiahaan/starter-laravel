<?php

namespace App\Livewire\App;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Helpers\Toast;
use App\Helpers\Alert;
use App\Notifications\TestNotification;
use Carbon\Carbon;

class Dashboard extends Component
{
    public function mount()
    {
        if (request()->has('test-redirect-alert')) {
            Alert::success('Hello, world!');
            return redirect()->route('app.index');
        }
    }

    public function showToast()
    {
        Toast::success('Hello, world! ');
    }
    
    public function testNotification()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->notify(new TestNotification());
        Toast::success('Notification sent!');
    }

    public function render()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return view('livewire.app.dashboard', [
            'user' => $user,
        ])->title('Dashboard');
    }
}
<?php

namespace App\Listeners;

use IlluminateAuthEventsLogin;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Carbon\Carbon;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateLastVisitAt
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    // public function handle(IlluminateAuthEventsLogin $event): void
    // {
    //     //
    //     Log::info('Login event triggered for user: ' . $event->user->id);

    //     $user = $event->user;
    //     $user->last_visit_at = Carbon::now();
    //     $user->save();

    //     Log::info('Updated last_visit_at for user: ' . $user->id);
    // }
    public function handle(Login $event): void
    {
        Log::info('Login event triggered for user: ' . $event->user->id);

        $user = $event->user;
        $user->last_visit_at = Carbon::now();
        $user->save();

        Log::info('Updated last_visit_at for user: ' . $user->id);
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       
    $upcomingExpiries = Item::whereDate('expiry_date', '=', now()->addDays(7))->get();

    foreach ($upcomingExpiries as $item) {
        $customer = $item->customer;
        $customer->notify(new ExpiryReminder($item));
    }
    }

    public function via($notifiable)
{
    return ['database'];
}

public function toDatabase($notifiable)
{
    return [
        'item_id' => $this->item->id,
        'item_name' => $this->item->item_name,
        'message' => $this->item->item_name . "is near to expiry",
        'expiry_date' => $this->item->expiry_date,
    ];
}
}

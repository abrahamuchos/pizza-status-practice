<?php

namespace App\Console\Commands;

use App\Events\OrderUpdated;
use App\Models\Order;
use Illuminate\Console\Command;
use function Laravel\Prompts\confirm;
use function Laravel\Prompts\select;

class ChangeStatusOrderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'change-status-order';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Comando para cambiar el status de una orden';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        info('Change status order');
        $confirmed = confirm("Vamos a crear una nueva orden");
        $order = new Order();
        $order->save();
        $status = 'pending';

        while ($status != 'exit') {
            $status = select(
                label: 'A que estados cambiamos la orden?',
                options: ['pending', 'processing', 'completed', 'declined']
            );

            if($status == 'exit'){
                break;
            }

            $order->status = $status;
            $order->save();
            event(new OrderUpdated());

        }








    }
}

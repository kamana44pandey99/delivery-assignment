<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\OrderAssignmentService;
class AssignOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:assign-orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    public function __construct(
        protected OrderAssignmentService $orderAssignment
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->orderAssignment->assignOrders();
        $this->info('Orders assigned successfully.');
    }
}

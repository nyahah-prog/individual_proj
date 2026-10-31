
<?php

use Illuminate\Support\Facades\Route;
use App\Traits\ApiResponses;

Route::get('/ping', function () {
    return (new class {
        use ApiResponses;

        public function run()
        {
            return $this->ok(
                'Reservation Management System API is working!',
                [
                    'system' => 'Reservation Management System',
                    'version' => 'v1',
                    'status' => 'running'
                ]
            );
        }
    })->run();
});

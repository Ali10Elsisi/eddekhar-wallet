<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;


class HealthController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        //
                try {

     DB::connection()->getPdo();

            return response()->json([

                'status' => 'ok',

                'database' => true,

                'service' => 'wallet-service',

                'timestamp' => now(),
            ]);

        } catch (Exception $exception) {

            return response()->json([

                'status' => 'failed',

                'database' => false,

                'service' => 'wallet-service',

                'error' => $exception->getMessage(),

            ], 500);
        }
    }
}

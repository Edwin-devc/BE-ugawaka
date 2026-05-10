<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::all();

        return response()->json([
            'services' => $services,
        ]);
    }

    public function show(Request $request, Service $service)
    {
        $service->load('providers');

        return response()->json([
            'service' => $service,
        ]);
    }
}

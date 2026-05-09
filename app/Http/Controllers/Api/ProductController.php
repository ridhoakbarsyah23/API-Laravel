<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // ambil bearer token
        $token = $request->bearerToken();

        // cek secret key
        if ($token !== 'Qw3rty09!@#') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // validasi request
        $request->validate([
            'name_customers' => 'required|string',
            'date_request' => 'required'
        ]);

        return response()->json([
            "result" => [
                [
                    "name_customers" => $request->name_customers,
                    "items" => "Lampu bohlam LED 20 WATT",
                    "dicount" => "0,02",
                    "fix_price" => "19600"
                ],
                [
                    "name_customers" => $request->name_customers,
                    "items" => "Mouse wireless logitech",
                    "dicount" => "0,035",
                    "fix_price" => "175000"
                ]
            ]
        ]);
    }
}
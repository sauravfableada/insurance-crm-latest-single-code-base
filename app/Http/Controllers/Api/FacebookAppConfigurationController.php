<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FacebookAppConfiguration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FacebookAppConfigurationController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => FacebookAppConfiguration::latest('id')->first(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'app_id' => 'required|string|max:255',
            'app_secret' => 'required|string|max:255',
            'phone_number_id' => 'required|string|max:255',
            'business_account_id' => 'nullable|string|max:255',
            'access_token' => 'required|string',
            'verify_token' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $config = FacebookAppConfiguration::latest('id')->first() ?? new FacebookAppConfiguration();
        $config->fill($validator->validated());
        $config->is_active = $request->boolean('is_active', true);
        $config->save();

        return response()->json([
            'status' => true,
            'message' => 'WhatsApp Business API configuration saved successfully.',
            'data' => $config,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeneralSetting;
use Toastr;


class FraudCheckController extends Controller
{
    // Show API Key Form
    public function fraudCheckSetting()
    {
        $setting = GeneralSetting::latest()->first();
        return view('backEnd.fraudCheck.setting', compact('setting'));
    }

    // Save API Key
    public function fraudCheckSettingStore(Request $request)
    {
        $request->validate([
            'fraud_check_bd_api' => 'required'
        ]);

        $setting = GeneralSetting::first();
        $setting->fraud_check_bd_api = $request->fraud_check_bd_api;
        $setting->save();

        Toastr::success('Success','Fraud Checker API Key Updated Successfully!');
        return redirect()->back();
    }


    // Show Number Check Form
    public function fraudCheck()
    {
        return view('backEnd.fraudCheck.check');
    }


    // Check API
    public function fraudCheckSubmit(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:11'
        ]);

        $setting = GeneralSetting::first();

        if (!$setting->fraud_check_bd_api) {
            return back()->with('error', 'API Key not found! Please add it first.');
        }

        $api_key = $setting->fraud_check_bd_api;

        $url = "https://fraudchecker.link/api/v1/qc/";
        $data = ['phone' => $request->phone];

        $options = [
            'http' => [
                'header'  => "Authorization: Bearer " . $api_key . "\r\n" .
                             "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data),
                'timeout' => 30
            ]
        ];

        $context  = stream_context_create($options);
        $response = @file_get_contents($url, false, $context);

        if ($response === FALSE) {
            return back()->with('error', 'API request failed.')->withInput();
        }

        $result = json_decode($response, true);
        return view('backEnd.fraudCheck.check', compact('result'));
    }
}

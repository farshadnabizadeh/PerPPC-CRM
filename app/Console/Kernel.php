<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use \App\Models\RefreshModel;
use Carbon\Carbon;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->call(function () {
            $client = new Client();
            try {
                $response = $client->request('POST', 'https://accounts.zoho.com/oauth/v2/token', [
                    'form_params' => [
                        'refresh_token' => env('ZOHO_REFRESH_TOKEN'),
                        'client_id' => env('ZOHO_CLIENT_ID'),
                        'client_secret' => env('ZOHO_CLIENT_SECRET'),
                        'grant_type' => 'refresh_token',
                    ]
                ]);
                $statusCode = $response->getStatusCode();
                $body = $response->getBody()->getContents();

                if(RefreshModel::count()>0){
                    $update = RefreshModel::first();
                    $update->access_token=json_decode($body, true)['access_token'];
                    $update->api_domain=json_decode($body, true)['api_domain'];
                    $update->token_type=json_decode($body, true)['token_type'];
                    $update->expires_in=json_decode($body, true)['expires_in'];
                    if($update->save()){
                        Log::info('Token Refreshed at :'.Carbon::now());
                    }else{
                        Log::info('Token Refreshing Failed at :'.Carbon::now());
                    }
                }else{
                    $Create = RefreshModel::create([
                        'access_token'=>json_decode($body, true)['access_token'],
                        'api_domain'=>json_decode($body, true)['api_domain'],
                        'token_type'=>json_decode($body, true)['token_type'],
                        'expires_in'=>json_decode($body, true)['expires_in'],
                    ]);
                    if($Create){
                        Log::info('Token Created at :'.Carbon::now());
                    }else{
                        Log::info('Token Creating Failed at :'.Carbon::now());
                    }
                }
                
            } catch (\GuzzleHttp\Exception\GuzzleException $e) {
                Log::error($e->getMessage());
            }
        })->hourly();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}

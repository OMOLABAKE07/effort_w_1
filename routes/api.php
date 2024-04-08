<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

//  EDUTAMS REGISTRATION FROM OGSERA ROUTE
Route::post('/edutams/register_schools', 'OgmoestController@store_ogsera_tenant')->name('register_private_schools');
Route::post('/edutams/delete_tenant', 'OgmoestController@delete_tanant_if_error')->name('delete_tenant');
Route::post('/edutams/update_admin_email', 'OgmoestController@update_admin_email')->name('update_admin_email');
Route::post('/edutams/stats', 'OgmoestController@get_profiling_stats')->name('stats');
Route::post('/edutams/bece/payment/verify', 'BeceController@verify_payment')->name('bece.payment.verify');

// EDUTAMS REGISTRATION FROM WEMA
Route::post('/agent/wema/register_schools', 'WemaController@store_wema_tenant')->name('register_from_wema');

//  EduTAMS Chatbot implememtation (webhook url)
Route::post('/webhook/callback', 'ChatBotController@hand7leWebhook')->name('webhook.callback');


Route::post('/another', function () {
    return 3456;
});

Route::post('/send-whatsapp-message', 'App\Result\Upload\ResultMessagingController@sendWhatsAppMessage');

<?php

// use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Redis;

Route::group(['prefix' => 'admin' , 'as' => 'admin.'], function(){

    Route::get('/login', 'Auth\AdminAuthController@showLoginForm')->name('login');
    Route::get('/login-form', 'Auth\AdminAuthController@showLoginForm')->name('login');
    Route::post('/login', 'Auth\AdminAuthController@login')->name('login.post');
    Route::get('/logout', 'Auth\AdminAuthController@logout')->name('logout');
    Route::get('/secure', 'AdminController@secure')->name('secure');

    // Registration Routes...
    Route::get('/register', 'Auth\AdminAuthController@showRegistrationForm');
    Route::post('/register', 'Auth\AdminAuthController@register');

    // Password Reset Routes...
    Route::get('password/reset/{token?}', 'Auth\AdminPasswordController@showResetForm');
    Route::post('password/email', 'Auth\AdminPasswordController@sendResetLinkEmail');
    Route::post('password/reset', 'Auth\AdminPasswordController@reset');

    // Admin Dashboard
    Route::get('/', 'AdminController@dashboard')->name('dashboard');

    // Payement routes
    Route::get('/payment/failure' , 'ApplicationController@payment_failure')->name('payment.failure');
    Route::get('/payment', 'AdminController@payment_list')->name('payments');
    Route::post('/payments/datatable/list', 'AdminController@payments_list_datatable')->name('payments.datatablelist');

    // User CRUD Operations
    Route::get('/users/list', 'Admin\UserController@index')->name('users');
    Route::get('/users/list-users', 'Admin\UserController@list')->name('users.lists');
    Route::get('/users/create', 'Admin\UserController@create')->name('users.create');
    Route::post('/users/datatable/status', 'Admin\UserController@changeStatus')->name('users.changeStatus');    
    Route::get('/users/verify/{id}', 'Admin\UserController@adminUserVerify')->name('users.adminUserVerify');    
    Route::get('/users/unverify/{id}', 'Admin\UserController@adminUserUnverify')->name('users.adminUserUnverify');
    Route::get('/users/edit/{id}', 'Admin\UserController@edit')->name('users.edit');
    Route::post('/users/save', 'Admin\UserController@save')->name('users.save');
    Route::post('/users/update', 'Admin\UserController@update')->name('users.update');
    Route::get('/users/delete/{id}', 'Admin\UserController@delete')->name('users.delete');
    
    Route::get('/users/status','AdminController@users_status_change')->name('users.status');

    //Redeems
    Route::get('/redeems/{id?}', 'AdminController@user_redeem_requests')->name('users.redeems');
    Route::post('/redeems/pay', 'AdminController@user_redeem_pay')->name('users.redeem.pay');

    // Payment details
    Route::get('revenues/dashboard' , 'AdminController@revenues')->name('revenues.dashboard');
    Route::get('revenues/ppv-payments' , 'AdminController@ppv_payments')->name('revenues.ppv_payments');
    Route::get('/revenues/subscription/payments/{id?}' , 'AdminController@subscription_payments')->name('revenues.subscription-payments');
    Route::get('live-video/payments', 'AdminController@live_video_payments')->name('live.videos.payments');

    // Settings
    Route::get('settings' , 'AdminController@settings')->name('settings');
    Route::post('save_common_settings' , 'AdminController@save_common_settings')->name('save.common-settings');
    Route::post('settings' , 'AdminController@settings_process')->name('save.settings');
    Route::post('settings/email' , 'AdminController@email_settings_process')->name('email.settings.save');

    // Admin profile pages
    Route::get('/profile', 'AdminController@profile')->name('profile');
    Route::post('/profile/save', 'AdminController@profile_process')->name('save.profile');
    Route::post('/change/password', 'AdminController@change_password')->name('change.password');

    // user_Subscriptions
    Route::get('/user_subscriptions/index', 'AdminController@user_subscriptions_index')->name('user_subscriptions.index');
    Route::get('/user_subscriptions/create', 'AdminController@user_subscriptions_create')->name('user_subscriptions.create');
    Route::get('/user_subscriptions/edit', 'AdminController@user_subscriptions_edit')->name('user_subscriptions.edit');
    Route::post('/user_subscriptions/create', 'AdminController@user_subscriptions_save')->name('user_subscriptions.save');
    Route::get('/user_subscriptions/delete', 'AdminController@user_subscriptions_delete')->name('user_subscriptions.delete');
    Route::get('/user_subscriptions/view', 'AdminController@user_subscriptions_view')->name('user_subscriptions.view');
    Route::get('/user_subscriptions/status', 'AdminController@user_subscriptions_status')->name('user_subscriptions.status');
    Route::get('/user_subscriptions/payments', 'AdminController@user_subscriptions_payments')->name('user_subscriptions.payments');

    /** Routes By Jaypal Raj **/
    /** Occupation Routes **/
    // User CRUD Operations
    Route::get('/occupations', 'Admin\OccupationController@index')->name('occupation.index');
    Route::get('/occupation/list', 'Admin\OccupationController@list')->name('occupation.list');
    Route::get('/occupation/create', 'Admin\OccupationController@create')->name('occupation.create');
    Route::post('/occupation/checkname', 'Admin\OccupationController@checkName')->name('occupation.checkname');
    Route::post('/occupation/save', 'Admin\OccupationController@save')->name('occupation.save');
    Route::post('/occupation/cropiamge', 'Admin\OccupationController@cropImage')->name('occupation.cropimage');
    Route::post('/occupation/status', 'Admin\OccupationController@changeStatus')->name('occupation.changeStatus');
    Route::get('/occupation/edit/{id}', 'Admin\OccupationController@edit')->name('occupation.edit');    
    Route::post('/occupation/update', 'Admin\OccupationController@update')->name('occupation.update');
    Route::delete('/occupation/delete/{id}', 'Admin\OccupationController@delete')->name('occupation.delete');


    /* Home Banner Route */
    Route::get('/homebanner', 'Admin\HomeBannerController@index')->name('homebanner.index');
    Route::get('/homebanner/list', 'Admin\HomeBannerController@list')->name('homebanner.list');
    Route::get('/homebanner/create', 'Admin\HomeBannerController@create')->name('homebanner.create');
    Route::post('/homebanner/checkname', 'Admin\HomeBannerController@checkName')->name('homebanner.checkname');
    Route::post('/homebanner/save', 'Admin\HomeBannerController@save')->name('homebanner.save');
    Route::post('/homebanner/status', 'Admin\HomeBannerController@changeStatus')->name('homebanner.changeStatus');
    Route::get('/homebanner/edit/{id}', 'Admin\HomeBannerController@edit')->name('homebanner.edit');
    Route::post('/homebanner/update', 'Admin\HomeBannerController@update')->name('homebanner.update');
    Route::delete('/homebanner/delete/{id}', 'Admin\HomeBannerController@delete')->name('homebanner.delete');

    Route::post('/user/cropiamge', 'AdminController@cropUserImage')->name('user.cropimage');

    /** Privacy page Routes **/
    Route::get('/privacy', 'Admin\CMSController@privacy')->name('cms.privacy');
    Route::post('/privacy', 'Admin\CMSController@privacy')->name('cms.save-privacy');

    /** Terms page Routes **/
    Route::get('/terms', 'Admin\CMSController@terms')->name('cms.terms');
    Route::post('/terms', 'Admin\CMSController@terms')->name('cms.save-terms');

    /** FAQ Routes **/
    Route::get('/faq', 'Admin\FAQController@index')->name('faq.index');
    Route::get('/faq/list', 'Admin\FAQController@list')->name('faq.list');
    Route::get('/faq/create', 'Admin\FAQController@create')->name('faq.create');
    Route::post('/faq/checkname', 'Admin\FAQController@checkName')->name('faq.checkname');
    Route::post('/faq/save', 'Admin\FAQController@save')->name('faq.save');
    Route::post('/faq/cropiamge', 'Admin\FAQController@cropImage')->name('faq.cropimage');
    Route::post('/faq/status', 'Admin\FAQController@changeStatus')->name('faq.changeStatus');
    Route::get('/faq/edit/{id}', 'Admin\FAQController@edit')->name('faq.edit');    
    Route::post('/faq/update', 'Admin\FAQController@update')->name('faq.update');
    Route::delete('/faq/delete/{id}', 'Admin\FAQController@delete')->name('faq.delete');

    /** Site Setting Routes **/
    Route::post('site-settings' , 'Admin\SettingsController@site_settings')->name('save.sitesettings');
    Route::post('/site-settings/cropiamge', 'Admin\SettingsController@cropSiteLogo')->name('sitesettings.croplogo');

    /* Revenue Setting */
    Route::post('/revenue-settings', 'Admin\SettingsController@revenue_settings')->name('save.revenuesettings');

    /* Tokbox Setting */
    Route::post('/tokbox-settings', 'Admin\SettingsController@tokbox_settings')->name('save.tokboxsettings');

    /* Social Auth Setting */
    Route::post('/socialauth-settings', 'Admin\SettingsController@socialauth_settings')->name('save.socialauthsettings');

    /* Stripe Setting */
    Route::post('/stripe-settings', 'Admin\SettingsController@stripe_settings')->name('save.stripesettings');

    /* Email Setting */
    Route::post('/email-settings', 'Admin\SettingsController@email_settings')->name('save.emailsettings');

    /* Contacts/social media Setting */
    Route::post('/contacts-settings', 'Admin\SettingsController@contact_settings')->name('save.contactssettings');

    /* Other Setting */
    Route::post('/other-settings', 'Admin\SettingsController@other_settings')->name('save.othersettings');

    /** Ads Routes **/
    Route::get('/ads', 'Admin\AdsController@index')->name('ads.index');
    Route::get('/ads/list', 'Admin\AdsController@list')->name('ads.list');
    Route::get('/ads/create', 'Admin\AdsController@create')->name('ads.create');
    Route::post('/ads/save', 'Admin\AdsController@save')->name('ads.save');
    Route::post('/ads/cropiamge', 'Admin\AdsController@cropImage')->name('ads.cropimage');
    Route::post('/ads/status', 'Admin\AdsController@changeStatus')->name('ads.changeStatus');
    Route::get('/ads/edit/{id}', 'Admin\AdsController@edit')->name('ads.edit');    
    Route::post('/ads/update', 'Admin\AdsController@update')->name('ads.update');
    Route::delete('/ads/delete/{id}', 'Admin\AdsController@delete')->name('ads.delete');

    /* Admin Analytics Routes */

    # Users Streaming Live
    Route::get('/analytics/users-streaming', 'Admin\AnalyticsController@users_streaming_page')->name('analytics.users_streaming_page');
    Route::get('/analytics/users-streaming-data', 'Admin\AnalyticsController@users_streaming_data')->name('analytics.users_streaming_data');

    # Live Users Watching Stream
    Route::get('/analytics/users-watching-streaming', 'Admin\AnalyticsController@users_watching_streaming_page')->name('analytics.users_watching_streaming_page');
    Route::get('/analytics/users-watching-streaming-data', 'Admin\AnalyticsController@users_watching_streaming_data')->name('analytics.users_watching_streaming_data');

    # Payments Per Country
    Route::get('/analytics/payments-per-country', 'Admin\AnalyticsController@payments_per_country_page')->name('analytics.payments_per_country_page');
    Route::get('/analytics/payments-per-country-data', 'Admin\AnalyticsController@payments_per_country_data')->name('analytics.payments_per_country_data');

    # Top Earners 
    Route::get('/analytics/top-earners', 'Admin\AnalyticsController@top_earners_page')->name('analytics.top_earners_page');
    Route::get('/analytics/top-earners-data', 'Admin\AnalyticsController@top_earners_data')->name('analytics.top_earners_data');

    # Top Categories 
    Route::get('/analytics/top-categories', 'Admin\AnalyticsController@top_categories_page')->name('analytics.top_categories_page');
    Route::get('/analytics/top-categories-data', 'Admin\AnalyticsController@top_categories_data')->name('analytics.top_categories_data');

    # Country Users Streaming From 
    Route::get('/analytics/country-users-streaming-from', 'Admin\AnalyticsController@country_users_streaming_from_page')->name('analytics.country_users_streaming_from_page');
    Route::get('/analytics/country-users-streaming-from-data', 'Admin\AnalyticsController@country_users_streaming_from_data')->name('analytics.country_users_streaming_from_data');

    # Country Users Watching From 
    Route::get('/analytics/country-users-watching-from', 'Admin\AnalyticsController@country_users_watching_from_page')->name('analytics.country_users_watching_from_page');
    Route::get('/analytics/country-users-watching-from-data', 'Admin\AnalyticsController@country_users_watching_from_data')->name('analytics.country_users_watching_from_data');

    # Earning
    Route::get('/analytics/earning', 'Admin\AnalyticsController@earning_daily_page')->name('analytics.earning_daily_page');
    Route::post('/analytics/earning-daily-data', 'Admin\AnalyticsController@earning_data')->name('analytics.earning_data');

    /* FEATURED EVENTS ROUTE */
    Route::get('/events', 'Admin\EventsController@index')->name('event.index');
    Route::get('/event/list', 'Admin\EventsController@list')->name('event.list');
    Route::get('/event/create', 'Admin\EventsController@create')->name('event.create');
    Route::post('/event/save', 'Admin\EventsController@save')->name('event.save');
    Route::get('/event/edit/{id}', 'Admin\EventsController@edit')->name('event.edit');    
    Route::post('/event/update', 'Admin\EventsController@update')->name('event.update');
    Route::delete('/event/delete/{id}', 'Admin\EventsController@delete')->name('event.delete');
    Route::get('/event/trailer/{id}', 'Admin\EventsController@trailer')->name('event.trailer');
    Route::get('/event/add_ingredients/{id}', 'Admin\EventsController@addIngredients')->name('event.addIngredients');
    Route::get('/event/view_ingredients/{id}', 'Admin\EventsController@viewIngredients')->name('event.viewIngredients');
    Route::post('/event/save_ingredients', 'Admin\EventsController@save_ingredients')->name('event.save_ingredients');
    Route::get('/event/get-eventIngredient/{id}', 'Admin\EventsController@getIngredients')->name('event.getIngredients');
    Route::get('/event/edit-eventIngredient/{id}', 'Admin\EventsController@editIngredients')->name('event.editIngredients');
    Route::post('/event/update-eventIngredient', 'Admin\EventsController@updateEventIngredient')->name('event.updateIngredient');

    /* FESTIVALS ROUTE */
    Route::get('/festivals', 'Admin\FestivalsController@index')->name('festival.index');
    Route::post('/festival/crop-image', 'Admin\FestivalsController@cropImage')->name('festival.cropimage');
    Route::get('/festival/list', 'Admin\FestivalsController@list')->name('festival.list');
    Route::get('/festival/create', 'Admin\FestivalsController@create')->name('festival.create');
    Route::post('/festival/save', 'Admin\FestivalsController@save')->name('festival.save');
    Route::get('/festival/edit/{id}', 'Admin\FestivalsController@edit')->name('festival.edit');    
    Route::post('/festival/update', 'Admin\FestivalsController@update')->name('festival.update');
    Route::get('/festival/delete/{id}', 'Admin\FestivalsController@delete')->name('festival.delete');

    /* FESTIVAL EVENTS ROUTE */
    Route::get('/festival-event', 'Admin\FestivalEventsController@index')->name('festival.event.index');
    Route::get('/festival-event/list', 'Admin\FestivalEventsController@list')->name('festival.event.list');
    Route::get('/festival-event/getFestival/{id}', 'Admin\FestivalEventsController@getFestivalDetails')->name('festival.event.getFestivalDetails');
    Route::get('/festival-event/create', 'Admin\FestivalEventsController@create')->name('festival.event.create');
    Route::post('/festival-event/save', 'Admin\FestivalEventsController@save')->name('festival.event.save');
    Route::get('/festival-event/edit/{id}', 'Admin\FestivalEventsController@edit')->name('festival.event.edit');    
    Route::post('/festival-event/update', 'Admin\FestivalEventsController@update')->name('festival.event.update');
    Route::delete('/festival-event/delete/{id}', 'Admin\FestivalEventsController@delete')->name('festival.event.delete');


    Route::get('/festival-event/add_ingredients/{id}', 'Admin\FestivalEventsController@addIngredients')->name('festival.event.addIngredients');
    Route::get('/festival-event/view_ingredients/{id}', 'Admin\FestivalEventsController@viewIngredients')->name('festival.event.viewIngredients');
    Route::post('/festival-event/save_ingredients', 'Admin\FestivalEventsController@save_ingredients')->name('festival.event.save_ingredients');
    Route::get('/festival-event/get-eventIngredient/{id}', 'Admin\FestivalEventsController@getIngredients')->name('festival.event.getIngredients');
    Route::get('/festival-event/edit-eventIngredient/{id}', 'Admin\FestivalEventsController@editIngredients')->name('festival.event.editIngredients');
    Route::post('/festival-event/update-eventIngredient', 'Admin\FestivalEventsController@updateEventIngredient')->name('festival.event.updateIngredient');



    /* INGREDIENT CATEGORIES ROUTE */
    Route::get('/ingredient/categories', 'Admin\IngredientController@categories')->name('ingredient.category.index');
    Route::get('/ingredient/categories/list', 'Admin\IngredientController@categoriesList')->name('ingredient.category.list');
    Route::post('/ingredient/categories/status', 'Admin\IngredientController@changeCategoryStatus')->name('ingredients.categories.changeStatus');
    Route::get('/ingredient/categories/create', 'Admin\IngredientController@createCategory')->name('ingredient.category.create');
    Route::post('/ingredient/categories/cropiamge', 'Admin\IngredientController@cropImage')->name('ingredient.category.cropimage');
    Route::post('/ingredient/categories/checkname', 'Admin\IngredientController@checkCategoryName')->name('ingredient.category.checkname');
    Route::post('/ingredient/categories/save', 'Admin\IngredientController@saveCategory')->name('ingredient.category.save');
    Route::get('/ingredient/categories/edit/{id}', 'Admin\IngredientController@editCategory')->name('ingredient.category.edit');
    Route::post('/ingredient/categories/update', 'Admin\IngredientController@updateCategory')->name('ingredient.category.update');
    Route::delete('/ingredient/categories/delete/{id}', 'Admin\IngredientController@deleteCategory')->name('ingredient.category.delete');

    /* INGREDIENTS ROUTE */
    Route::get('/ingredient/subcategories', 'Admin\IngredientController@ingredients')->name('ingredient.subcategories.index');
    Route::get('/ingredient/subcategories/list', 'Admin\IngredientController@ingredientList')->name('ingredient.subcategories.list');
    Route::post('/ingredient/subcategories/status', 'Admin\IngredientController@changeIngredientStatus')->name('ingredients.subcategories.changeStatus');
    Route::get('/ingredient/subcategories/create', 'Admin\IngredientController@createIngredient')->name('ingredient.subcategories.create');
    Route::post('/ingredient/subcategories/save', 'Admin\IngredientController@saveIngredient')->name('ingredient.subcategories.save');
    Route::get('/ingredient/subcategories/edit/{id}', 'Admin\IngredientController@editIngredient')->name('ingredient.subcategories.edit');
    Route::post('/ingredient/subcategories/update', 'Admin\IngredientController@updateIngredient')->name('ingredient.subcategories.update');
    Route::delete('/ingredient/subcategories/delete/{id}', 'Admin\IngredientController@deleteIngredient')->name('ingredient.subcategories.delete');
});

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/


Route::get('/clear-cache', function() {
    $exitCode = Artisan::call('config:cache');
    return back();
})->name('clear-cache');

	Route::get('/phpinfo', function() {
    
    return phpinfo();
})->name('php-info');
//comon route for locations
Route::get('f/country', 'Controller@getCountry')->name('get.country');
Route::get('f/state', 'Controller@getState')->name('get.state');
Route::get('f/city', 'Controller@getCity')->name('get.city');

//check for comon validation
Route::post('common_check_exist', 'Controller@common_check_exist')->name('common_check_exist');

// Generral configuration routes 
Route::post('project/configurations' , 'ApplicationController@configuration_site');
Route::get('countries', 'Controller@countries')->name('countries');
Route::get('ethnicity', 'Controller@ethnicity')->name('ethnicity');
Route::post('states', 'Controller@states')->name('states');
Route::get('occupations', 'Controller@occupations')->name('occupations');
Route::post('topfilter', 'Controller@topfilter')->name('topfilter');

// UI
Route::get('/video_notification' , 'SampleController@video_notification');

// Unused Sample Routes
Route::get('/addIndex', 'ApplicationController@addIndex')->name('addIndex');
Route::get('/addAll', 'ApplicationController@addAllVideoToEs')->name('addAll');
Route::post('select/sub_category' , 'ApplicationController@select_sub_category')->name('select.sub_category');
Route::post('select/genre' , 'ApplicationController@select_genre')->name('select.genre');

// Chat Message save
Route::get('message/save' , 'ApplicationController@message_save')->name('message.save');

// Cron jobs

// Application Routes
Route::get('/generate/index' , 'ApplicationController@generate_index');
Route::get('/payment/failure' , 'ApplicationController@payment_failure')->name('payment.failure');
Route::get('/email/verification' , 'ApplicationController@email_verify')->name('email.verify');

// Installation
Route::get('/install/configure', 'InstallationController@install')->name('installTheme');
Route::get('/system/check', 'InstallationController@system_check_process')->name('system-check');
Route::post('/install/theme', 'InstallationController@theme_check_process')->name('install.theme');
Route::post('/install/settings', 'InstallationController@settings_process')->name('install.settings');
Route::get('/user_session_language/{lang}', 'ApplicationController@set_session_language')->name('user_session_language');
Route::get('admin-control', 'ApplicationController@admin_control')->name('control');
Route::post('admin-control', 'ApplicationController@save_admin_control')->name('admin.save.control');
Route::get('/user/searchall' , 'ApplicationController@search_video')->name('search');
Route::any('/user/search' , 'ApplicationController@search_all')->name('search-all');

// Social Login
Route::post('/social', array('as' => 'SocialLogin' , 'uses' => 'SocialAuthController@redirect'));
Route::get('/callback/{provider}', 'SocialAuthController@callback');
Route::get('/google-callback', 'SocialAuthController@handleGoogleCallback');
Route::get('/facebook-callback', 'SocialAuthController@handleFacebookCallback');
Route::post('/register-next-step', 'SocialAuthController@registerNextStep')->name('register.next.step');

// Embed Links
Route::get('/embed', 'ApplicationController@embed_video')->name('embed_video');

// Admin to users login
Route::get('/master/login', 'UserController@master_login')->name('master.login');

// CRON
Route::get('/publish/video', 'ApplicationController@cron_publish_video')->name('publish');
Route::get('/notification/payment', 'ApplicationController@send_notification_user_payment')->name('notification.user.payment');
Route::get('/payment/expiry', 'ApplicationController@user_payment_expiry')->name('user.payment.expiry');
Route::get('/cron_delete_video', 'ApplicationController@cron_delete_video');    

// Static Pages
Route::get('/privacy', 'UserApiController@privacy')->name('user.privacy');
Route::get('/help', 'UserApiController@help')->name('user.help');
Route::get('/terms_condition', 'UserApiController@terms')->name('user.terms');
Route::get('/about', 'ApplicationController@about')->name('user.about');
Route::get('/privacy_policy', 'ApplicationController@privacy')->name('user.privacy_policy');
Route::get('/terms', 'ApplicationController@terms')->name('user.terms-condition');
Route::get('/page_view/{id}', 'UserController@page_view')->name('page_view');
Route::get('/categoryvideos/{id}', 'ApplicationController@categoryvideos')->name('category.videos');

Route::group(['as' => 'user.'], function() {
    Route::get('user-live-session', 'HomeController@userLiveOneToOne')->name('userLiveOneToOne');
    Route::get('user-card/{id}', 'HomeController@userCard')->name('userCard');
    Route::get('user-follow/{id}', 'UserController@followUser')->name('userFollow');
    Route::get('user-unfollow/{id}', 'UserController@unfollowUser')->name('userUnFollow');
    Route::get('events-list/{id}', 'HomeController@eventList')->name('eventList');
    Route::get('events-detail/{id}', 'HomeController@eventDetail')->name('eventDetail');
    Route::get('live-session-detail/{id}', 'HomeController@liveSessionDetail')->name('liveSessionDetail');
    Route::get('user_event_list/{id}', 'HomeController@userEventList')->name('userEventList');
    Route::get( 'live-sessions', 'LiveSessionController@index' )->name( 'liveSessions' );
    Route::get('category-video/{id}', 'CategoryVideoController@index')->name('categoryVideo');
    Route::post( 'filter-sessions-by-category', 'LiveSessionController@filterSessionsByCategory' )->name( 'sessions.filterByCategory' );
    Route::post( 'filter-sessions-by-username', 'LiveSessionController@filterSessionsByUsername' )->name( 'sessions.filterByUsername' );

    Route::get('recipe-detail/{id}', 'HomeController@recipeDetail')->name('recipeDetail');
    Route::get( 'all-recipes', 'RecipeController@index' )->name( 'allRecipes' );
    Route::post( 'filter-recipe-by-category', 'RecipeController@filterRecipeByCategory' )->name( 'filterRecipeByCategory' );
    Route::post( 'filter-recipe-by-username', 'RecipeController@filterRecipeByUsername' )->name( 'filterRecipeByUsername' );

    Route::get('all-countries', 'CountryController@allcountry')->name('allcountry');

    Route::get('country/{id}', 'CountryController@index')->name('filter-user-by-country');
    Route::post('country/sortbyprice', 'CountryController@sortByPrice')->name('country.sortByPrice');
    Route::post('country/clearfilters', 'CountryController@clearFilters')->name('country.clearFilters');

    Route::get('/', 'HomeController@index')->name('dashboard');
    Route::get('filter/{by}/{str}', 'UserController@filter')->name('filter');
    Route::get('/trending', 'UserController@trending')->name('trending');
    Route::get('channels', 'UserController@channels')->name('channel.list');
    Route::get('history', 'UserController@history')->name('history');
    Route::get('wishlist', 'UserController@wishlist')->name('wishlist');
    Route::get('channel/{id}', 'UserController@channel_videos')->name('channel');
    Route::get('video/{id}', 'UserController@single_video')->name('single');
    Route::get('ppv-video/{id}/{coupon_code?}','PaypalController@videoSubscriptionPay')->name('ppv-video-payment');
    Route::get('user/payment/video-status','PaypalController@getVideoPaymentStatus')->name('paypalstatus');
    Route::get('paypal_video','PaypalController@payPerVideo')->name('live_video_paypal');
    Route::get('user/payment/livevideo-status','PaypalController@getLiveVideoPaymentStatus')->name('live-paypalstatus');
    Route::get('login', 'Auth\AuthController@showLoginForm')->name('login.form');
    Route::post('login', 'Auth\AuthController@login')->name('login.post');
    Route::get('logout', 'Auth\AuthController@logout')->name('logout');

    // Registration Routes...
    Route::get('register', 'Auth\AuthController@showRegistrationFormNew')->name('register.form');
    Route::post('register', 'Auth\AuthController@registerNew')->name('register.post');

    // Password Reset Routes...
    Route::get('password/reset/{token?}', 'Auth\PasswordController@showResetForm');
    Route::post('password/email', 'Auth\PasswordController@sendResetLinkEmail');
    Route::post('password/reset', 'Auth\PasswordController@reset');
    Route::post('take_snapshot/{rid}', 'UserController@setCaptureImage')->name('setCaptureImage');    
    Route::get('profile', 'ProfileController@profile')->name('profile');
    Route::get('update/profile', 'ProfileController@update_profile')->name('update.profile');
    Route::delete('delete/profile', 'ProfileController@delete_profile')->name('delete.profile');
    Route::get('profile/states/{id}', 'ProfileController@getStateByCountryId')->name('profile.getStatesByCountryId');
    Route::post('update/profile', 'ProfileController@profile_save')->name('profile.save');
    Route::get('/profile/password', 'ProfileController@profile_change_password')->name('change.password');
    Route::post('/profile/password', 'ProfileController@profile_save_password')->name('profile.password');
    Route::post('/profile/checkemail', 'ProfileController@checkEmail')->name('profile.checkemail');
    Route::delete('profile/portfolio/delete/{id}', 'ProfileController@portfolioDelete')->name('profile.portfolio.delete');
    Route::delete('profile/video/delete/{id}', 'ProfileController@videoDelete')->name('profile.video.delete');
    Route::get('user_profile/{id}', 'ProfileController@userProfile')->name('userProfile');
    Route::get('user_videos/{id}', 'ProfileController@userVideos')->name('userVideos');
    Route::get('user/add_video', 'ProfileController@userAddVideos')->name('userAddVideos');
    Route::post('user/add-video', 'ProfileController@addVideo')->name('addVideo');
    Route::get('user/edit-video/{id}', 'ProfileController@editVideo')->name('editVideo');
    Route::post('user/update-video/{id}', 'ProfileController@updateVideo')->name('updateVideo');

    Route::get('user_recipe', 'ProfileController@userRecipes')->name('userRecipes');
    Route::get('user/add_recipe', 'ProfileController@userAddRecipes')->name('userAddRecipes');
    Route::post('user/add-recipe', 'ProfileController@addRecipe')->name('addRecipe');
    Route::get('user/view-recipe/{id}', 'ProfileController@viewRecipe')->name('viewRecipe');
    Route::get('user/edit-recipe/{id}', 'ProfileController@editRecipe')->name('editRecipe');
    Route::post('user/recipeUpdate/{id}', 'ProfileController@updateRecipe')->name('userUpdateRecipe');
    Route::delete('profile/recipe/delete/{id}', 'ProfileController@deleteRecipe')->name('recipeDelete');

    //photos
    Route::get('user_portfolio', 'ProfileController@userPortfolio')->name('userPortfolio');
    Route::get('user/view-portfolio/{id}', 'ProfileController@viewPortfolio')->name('viewPortfolio');
    Route::post('user/add-portfolio', 'ProfileController@addPortfolio')->name('addPortfolio');
    Route::post('user/add-hashtag', 'ProfileController@addHashtag')->name('addHashtag');
    Route::delete('user/portfolio/delete/{id}','ProfileController@deletePortfolio')->name('delete.portfolio');
    Route::post('user/hashtag/delete','ProfileController@deleteHashtag')->name('delete.hashtag');
    // Delete Account
    Route::get('/delete/account', 'UserController@delete_account')->name('delete.account');
    Route::post('/delete/account', 'UserController@delete_account_process')->name('delete.account.process');

    // Payment History
    Route::get('/getpaid/history', 'PaymentHistoryController@getpaid_history')->name('getpaid.history');
    Route::post('/getpaid/weekhistory', 'PaymentHistoryController@getpaidHistoryByWeek')->name('getpaid.week.History');
    Route::get('/payment/history', 'PaymentHistoryController@payment_history')->name('payment.history');
    
    // Datatable
    Route::get('/payment/datatable/paid_for_minutes/list', 'PaymentHistoryController@listingPFM')->name('paidforminutesDB');
    Route::get('/payment/datatable/received_for_minutes/list', 'PaymentHistoryController@listingRFM')->name('receivedforminutesDB');
    // Route::get('payment-video', 'UserController@payment_url')->name('payment_url');
    // Route::get('stripe-payment-video', 'UserController@stripe_payment_video')->name('stripe_payment_video');
    Route::post('/save_video_payment/{id}', 'UserController@save_video_payment')->name('save.video-payment');
    Route::get('/remove_payper_view/{id}', 'UserController@remove_payper_view')->name('remove_pay_per_view');

    // Paypal Payment
    Route::get('/paypal/{id}/{coupon_code?}','PaypalController@pay')->name('paypal');
    Route::get('/user/payment/status','PaypalController@getPaymentStatus')->name('paypalstatus');
    Route::get('/live_videos', 'UserController@live_videos')->name('live_videos');
    Route::get('/subscriptions', 'UserController@subscriptions')->name('subscriptions');
    Route::get('/subscription/save/{s_id}/u_id/{u_id}', 'UserController@user_subscription_save')->name('subscription.save');

    // Redeems
    Route::get('redeems/', 'UserController@redeems')->name('redeems');
    Route::get('send/redeem', 'UserController@send_redeem_request')->name('redeems.send.request');
    Route::get('redeem/request/cancel/{id?}', 'UserController@redeem_request_cancel')->name('redeems.request.cancel');

    // Card Routes
    Route::get('/card', 'CardController@index')->name('card.card_details');
    Route::post('/add-card', 'CardController@payment_card_add')->name('card.add_card');
    Route::get('/card/default/{id}', 'CardController@set_card_default')->name('card.default');
    Route::delete('/card/delete/{id}', 'CardController@payment_card_delete')->name('card.delete');
    Route::get('/stripe_payment', 'UserController@stripe_payment')->name('card.stripe_payment');
    Route::get('/ppv-stripe-payment', 'UserController@ppv_stripe_payment')->name('card.ppv-stripe-payment');

    // Live videos
    //darshan
    Route::get('disconnect/{id}', 'UserController@disconnect')->name('live_video.disconnect_broadcasting_new');
    Route::get('get-next-three-userlist/{id}', 'UserController@getNextUserInQue')->name('live_video.next-user');
    Route::get('user-disconnect/{id}', 'UserController@userDisconnect')->name('live_video.disconnect-user');
    Route::get('broadcasting_dummy', 'UserController@broadcasting_dummy')->name('live_video.start_broadcasting_dummy');

     /*** Jaypal Raj Routes - START ***/

    // Featured events
    Route::get( 'featured-events', 'EventsController@index' )->name( 'featuredEvents' );
    Route::get( 'featured-event-detail/{id}', 'EventsController@detailPage' )->name( 'featuredEventDetails' );
    Route::post( 'filter-events-by-category', 'EventsController@filterEventsByCategory' )->name( 'event.filterByCategory' );
    Route::post( 'filter-events-by-username', 'EventsController@filterEventsByUsername' )->name( 'event.filterByUsername' );
    Route::get( 'featured-events-calendar', 'EventsController@calendarView' )->name( 'featuredEventsCalendar' );
    Route::post( 'featured-events-by-date', 'EventsController@filterEventsByDate' )->name( 'filterByDate' );

    // Festival Events
    Route::get( 'festival-events', 'FestivalEventsController@index' )->name( 'festivalEvents' );
    Route::post( 'festival-events/search-by-name', 'FestivalEventsController@searchByName' )->name( 'festivalEvents.searchByName' );
    Route::get( 'festival-events-calendar', 'FestivalEventsController@calendarView' )->name( 'festivalEventsCalendar' );
    Route::get( 'festival-events/details/{id}', 'FestivalEventsController@detailPage' )->name( 'festivalEventsDetails' );
    Route::get( 'festival-events/view/{id}', 'FestivalEventsController@viewEvent' )->name( 'featuredEventView' );

     // Live Streaming GROUP SESSION
    // PUBLISHER
    Route::get('groupsession', 'Publisher\BroadcastController@createGroupSession')->name('group_session.publisher.calendar');
    Route::post('/groupsession/publisher/ingredients', ['as' => 'group_session.publisher.ingredients', 'uses' => 'Publisher\BroadcastController@ingredients']);
    Route::get('/groupsession/get-ingredient/{id}', ['as' => 'group_session.getIngredients', 'uses' => 'Publisher\BroadcastController@getIngredients']);
    Route::get('/groupsession/edit-ingredient/{id}', ['as' => 'group_session.editIngredients', 'uses' => 'Publisher\BroadcastController@editIngredients']);
    Route::post('/groupsession/update-ingredient', 'Publisher\BroadcastController@updateIngredient')->name('group_session.publisher.ingredients.update');
    Route::post('groupsession', 'Publisher\BroadcastController@saveGroupSession')->name('group_session.publisher.save');
    Route::get('groupsession/listing', 'Publisher\BroadcastController@listGroupSession')->name('group_session.publisher.list');
    Route::get('groupsession/edit/{id}', 'Publisher\BroadcastController@editGroupSession')->name('group_session.publisher.edit');
    Route::post('groupsession/update', 'Publisher\BroadcastController@updateGroupSession')->name('group_session.publisher.update');
    Route::delete('groupsession/delete/{id}', 'Publisher\BroadcastController@deleteGroupSession')->name('group_session.publisher.delete');
    Route::get('groupsession/publisher/waiting/{id}', 'Publisher\BroadcastController@waitingGSPublisher')->name('group_session.publisher.waiting');
    Route::post('groupsession/publisher/initiate', 'Publisher\BroadcastController@initiateGroupSession')->name('group_session.publisher.initiate');
    Route::get('groupsession/publisher/start', 'Publisher\BroadcastController@startGroupSession')->name('group_session.publisher.start');
    Route::get('groupsession/publisher/getSubscribers/{id}', 'Publisher\BroadcastController@getSubscribers')->name('group_session.publisher.getSubscribers');
    Route::post('groupsession/publisher/end', 'Publisher\BroadcastController@endGSPublisher')->name('group_session.publisher.endsession');
    Route::post('groupsession/publisher/leave', 'Publisher\BroadcastController@leaveGSPublisher')->name('group_session.publisher.leave');

    // SUBSCRIBERS
    Route::get('groupsession/publisher-sessions/{id}', 'Subscriber\BroadcastController@publisherSessions')->name('group_session.publisher.sessions');
    Route::get('groupsession/subscriber/book/{id}', 'Subscriber\BroadcastController@bookSession')->name('group_session.subscriber.bookSession');
    Route::post('groupsession/subscriber/pay', 'Subscriber\BroadcastController@payForSession')->name('group_session.subscriber.payForSession');
    Route::post('groupsession/subscriber/payforlive', 'Subscriber\BroadcastController@payForLiveSession')->name('group_session.subscriber.payForLiveSession');
    Route::get('groupsession/subscriber/waiting/{id}/{w_id}', 'Subscriber\BroadcastController@waitingGSSubscriber')->name('group_session.subscriber.waiting');
    Route::get('groupsession/subscriber/mybooking', 'Subscriber\BroadcastController@myBookings')->name('group_session.subscriber.myBookings');
    Route::get('groupsession/subscriber/checkHostLive/{id}', 'Subscriber\BroadcastController@CheckIfHostLive')->name('group_session.subscriber.CheckIfHostLive');
    Route::get('groupsession/subscriber/ad', 'Subscriber\BroadcastController@redirectToAdGS')->name('group_session.subscriber.redirectToAdGS');
    Route::get('ad-complete-gs/{u_id}/{w_id}', 'Subscriber\BroadcastController@adCompleateGS')->name('group_session.subscriber.ad-compleate');
    Route::get('groupsession/subscriber/join', 'Subscriber\BroadcastController@joinGroupSession')->name('group_session.subscriber.join');
    Route::post('groupsession/subscriber/saveid', 'Subscriber\BroadcastController@saveConnectionID')->name('group_session.subscriber.saveid');
    Route::post('groupsession/subscriber/removeid', 'Subscriber\BroadcastController@removeConnectionID')->name('group_session.subscriber.removeid');
    Route::post('groupsession/subscriber/update_signal', 'Subscriber\BroadcastController@updateVideoSignal')->name('group_session.subscriber.update_signal');
    Route::post('groupsession/subscriber/end', 'Subscriber\BroadcastController@endGSSubscriber')->name('group_session.subscriber.endsession');
    Route::post('groupsession/subscriber/leave', 'Subscriber\BroadcastController@leaveGSSubscriber')->name('group_session.subscriber.leave');
    Route::post('groupsession/subscriber/cohost_count', 'Subscriber\BroadcastController@coHostCount')->name('group_session.subscriber.coHostCount');
    Route::get('groupsession/publisher-session-trailer/{id}', 'Subscriber\BroadcastController@trailer')->name('group_session.publisher.session.trailer');

    Route::post('groupsession/get-disconnected-user', 'Subscriber\BroadcastController@getDisconnectedUser')->name('group_session.getDisconnectedUser');

    # SAVE SESSION AS WISHLIST
    Route::get('groupsession/subscriber/save/{id}', 'Subscriber\BroadcastController@saveSession')->name('group_session.subscriber.saveSession');
    Route::get('groupsession/subscriber/wishlist', 'Subscriber\BroadcastController@getWishlistSession')->name('group_session.subscriber.getWishlistSession');
    Route::delete('groupsession/subscriber/removewishlist/{id}', 'Subscriber\BroadcastController@removeWishlistSession')->name('group_session.subscriber.removeWishlistSession');
    Route::get('groupsession/publisher/userWishlisted/{id}', 'Publisher\BroadcastController@userWishlisted')->name('group_session.publisher.userWishlisted');
    Route::post('groupsession/publisher/getuserWishlisted', 'Publisher\BroadcastController@getuserWishlisted')->name('group_session.publisher.getuserWishlisted');

    // Invite user to group session
    Route::get('groupsession/publisher/invite-popup/{id}', 'Publisher\BroadcastController@openInviteModal')->name('group_session.publisher.openInviteModal');
    Route::post('groupsession/publisher/send-invitation', 'Publisher\BroadcastController@sendInvitationToSubscriber')->name('group_session.publisher.sendInvitationToSubscriber');
    Route::get('groupsession/subscriber/invite/{id}', 'Subscriber\BroadcastController@acceptInvitation')->name('group_session.subscriber.acceptInvitation');

    /* 28-04-2021 */
    Route::post( 'groupsession/subscriber/get-host-sessions', 'Subscriber\BroadcastController@getHostSessionByDate' )->name( 'group_session.subscriber.getHostSessionByDate' );
    Route::get( 'groupsession/subscriber/session-detail/{id}', 'Subscriber\BroadcastController@detailPage' )->name( 'group_session.subscriber.sessionDetails' );
     
    // Live Streaming One to many
    Route::get('category/{id}', 'CategoryController@index')->name('filter-user-by-category');
    Route::post('category/sortbyprice', 'CategoryController@sortByPrice')->name('category.sortByPrice');
    Route::post('session/sortbyprice', 'CategoryController@sortSessionByPrice')->name('category.sortSessionByPrice');
    Route::post('category/clearfilters', 'CategoryController@clearFilters')->name('category.clearFilters');
    Route::get('faq', 'CMSController@faq')->name('cms.faq');
    Route::get('terms', 'CMSController@terms')->name('cms.terms');
    Route::get('privacy', 'CMSController@privacy')->name('cms.privacy');

    Route::post('search', 'SearchController@search')->name('search.filter');
    Route::get('payment-video', 'HomeController@payment_url')->name('payment_url');
    Route::post('image-crop', 'ProfileController@imageCropPost')->name('profile.crop');
    Route::get('session/over', 'CMSController@publisherSessionOver')->name('session.over');
    Route::post('publisher/session/over', 'Publisher\BroadcastController@publisherSessionOver')->name('publisher.session.disconnect');
    Route::get('publisher/getamountsetup', 'Publisher\BroadcastController@publisherSetupData' )->name('publisher.setup');

    // ONE TO ONE SESSION ROUTES
    # PUBLISHER
    Route::post('broadcast', 'Publisher\BroadcastController@broadcast')->name('live_video.broadcast');
    Route::get('broadcasting', 'Publisher\BroadcastController@broadcasting')->name('live_video.start_broadcasting_new');

    /* 12-04-2021 */
    // CHAT ONLY SESSION ROUTES

    Route::get('attendeeWaiting/{id}', 'Publisher\BroadcastController@getAttendeeWaitingChatSession')->name('chatSession.getAttendeeWaiting');  
    Route::post('attendee/getLiveAttendee', 'Publisher\BroadcastController@getLiveAttendeeById')->name('chatSession.getAttendeeById');  
    Route::post('save-recording', 'Publisher\BroadcastController@saveRecording')->name('chatSession.saveRecording');  
    Route::post('save-chat-image', 'Publisher\BroadcastController@saveChatImage')->name('chatSession.saveChatImage');  

    /* 12-04-2021 */
    
    #SUBSCRIBERS
    Route::post('live-videos/payment', 'Subscriber\BroadcastController@live_videos_payment_url')->name('live-videos.payment-url');
    Route::post('live-videos/is-publisher-disconnect', 'Subscriber\BroadcastController@isPublisherDisconnect')->name('live-videos.is.publisher.disconnect');
    Route::get('stripe-payment-video', 'Subscriber\BroadcastController@stripe_payment_video')->name('stripe_payment_video');
    Route::get('subscriber-ad', 'Subscriber\BroadcastController@redirectToAd')->name('redirectToAd');
    Route::get('broadcasting-subscriber', 'Subscriber\BroadcastController@broadcastingNewSubscriber')->name('live_video.start_broadcasting_new_subscriber');
    Route::get('waiting-compleate/{id}/{c_id}/{w_id}', 'Subscriber\BroadcastController@waitingCompleate')->name('live_video.wait-compleate');
    Route::get('waiting', 'Subscriber\BroadcastController@waiting')->name('live_video.wait');
    Route::get('subscriber-disconnect/{id}', 'Subscriber\BroadcastController@subscriberDisconnect')->name('live_video.subscriber.disconnect');

    /*** Jaypal Raj Routes - END ***/
    
    // Point system urls
    Route::post('live_pointsgiving', 'UserController@broadcasting_pg')->name('live_pointsgiving');
    //Route::post('bc_pointsgiving', 'UserController@broadcasting_pg')->name('bc_pointsgiving');
    Route::post('live_gifters', 'UserController@broadcasting_gifters')->name('live_gifters');
    Route::post('live_pointsearned', 'UserController@broadcasting_pointsearned')->name('live_pointsearned');
    
    //user_subscriptions_invoice
    Route::post('live_pointpurchase', 'UserController@live_pointpurchase')->name('live_pointpurchase');

    // poit systems paymnet url------------------------------------------------------------------------
    Route::get('live_pointpurchase_payment/payment-stripe','UserController@live_pointpurchase_payment_by_stripe')->name('live_pointpurchase.payment-stripe');

    // Route::get('channel/subscriptions/payment-zero','UserController@user_subscriptions_payment_zero_plan')->name('user_subscriptions.payment-zero');

    // Success Payment
    // Route::get('channel/subscriptions/payment-success/{user_subscription_id}', 'UserController@user_subscriptions_payment_success')->name('user_subscriptions.payment-success');

    // Paypal payment
    Route::get('live_pointpurchase_payment/payment-paypal','PaypalController@user_pointspurchase_payment_by_paypal')->name('live_pointpurchase.payment-paypal');

    // Paypal payment status
    Route::get('live_pointpurchase_payment/paypal-status','PaypalController@user_pointspurchase_payment_paypal_status')->name('user_pointspurchase.payment-paypal-status');
    //--------------------------------------------------
     
     
    Route::get('subscription/payperminute', 'UserController@payperminute')->name('subscription.payperminute');
    Route::post('subscription/payperminute_update', 'UserController@payperminute_up')->name('subscription.payperminute_update');
    Route::get('stop-streaming', 'UserController@stop_streaming')->name('live_video.stop_streaming');
    Route::post('get_viewer_cnt','UserController@get_viewer_cnt')->name('live_video.get_viewer_cnt');
    Route::post('add/watch_count', 'UserController@watch_count')->name('add.watch_count');
    Route::post('/partialVideos', 'UserController@partialVideos')->name('video.get_videos');
    Route::post('/payment_mgmt_videos', 'UserController@payment_mgmt_videos')->name('video.payment_mgmt_videos');
    Route::get('invoice', 'UserController@invoice')->name('subscription.invoice');
    Route::get('ppv-invoice/{id}', 'UserController@ppv_invoice')->name('subscription.ppv_invoice');
    Route::get('subscription-type/{id}', 'UserController@pay_per_view')->name('subscription.pay_per_view');
    Route::get('pay-per-videos', 'UserController@payper_videos')->name('pay-per-videos');
    Route::post('payment-type/{id}', 'UserController@payment_type')->name('payment-type');
    Route::post('subscription/payment', 'UserController@subscription_payment')->name('subscription.payment');
    Route::get('subscription-success', 'UserController@payment_success')->name('subscription.success');
    Route::get('video-success/{id}', 'UserController@video_success')->name('video.success');
    Route::get('mychannels/list', 'UserController@my_channels')->name('channel.mychannel');
    // Route::post('/forgot/password', 'UserController@forgot_password')->name('forgot.password');
    Route::post('/forgot/password', 'ForgotPasswordController@forgot_password')->name('forgot.password');
    Route::get('subscription/history', 'UserController@subscription_history')->name('subscription.history');
    Route::post('/subscriptions/enable', 'UserController@subscriptions_autorenewal_enable')->name('subscriptions.enable-subscription');
    Route::post('/subscriptions/pause', 'UserController@subscriptions_autorenewal_pause')->name('subscriptions.pause-subscription');

    // Category view

    // Live Streaming video
    Route::get('/single/live/video/{id?}' , 'UserController@single_custom_live_video')->name('custom.live.view');
    Route::get('/custom/live/videos' , 'UserController@custom_live_videos')->name('custom.live.index');
    Route::get('live/history', 'UserController@live_history')->name('live.history');
    Route::post('/live/videos/mgmt', 'UserController@live_mgmt_videos')->name('live.video.mgmt');
    Route::get('android/video', 'UserController@android_web_page')->name('android.video');

    // Settings page
    Route::get('/settings' , 'UserController@settings');

    Route::get('/live/video/invoice', 'UserController@live_videos_invoice')->name('live-video.invoice');

    // Channel subscriptions
    Route::get('/channel-subscriptions', 'UserController@user_subscriptions_index')->name('user_subscriptions.index');
    Route::get('/channel/subscriptions/create', 'UserController@user_subscriptions_create')->name('user_subscriptions.create');
    Route::get('/channel/subscriptions/edit', 'UserController@user_subscriptions_edit')->name('user_subscriptions.edit');
    Route::post('/channel/subscriptions/save', 'UserController@user_subscriptions_save')->name('user_subscriptions.save');
    Route::post('/channel/subscriptions/status', 'UserController@user_subscriptions_status')->name('user_subscriptions.status');
    Route::get('/channel/subscriptions/delete', 'UserController@user_subscriptions_delete')->name('user_subscriptions.delete');    
    Route::get('/channel/subscriptions/subscribers', 'UserController@user_subscriptions_subscribers')->name('user_subscriptions.subscribers');
    Route::get('channel/subscriptions/invoice', 'UserController@user_subscriptions_invoice')->name('user_subscriptions.invoice');

    // based on the payment mode redirect to routes
    Route::any('channel/subscriptions/payment','UserController@user_subscriptions_payment')->name('user_subscriptions.payment');

    // Stripe payment
    Route::get('channel/subscriptions/payment-stripe','UserController@user_subscriptions_payment_by_stripe')->name('user_subscriptions.payment-stripe');
    Route::get('channel/subscriptions/payment-zero','UserController@user_subscriptions_payment_zero_plan')->name('user_subscriptions.payment-zero');

    // Success Payment 
    Route::get('channel/subscriptions/payment-success/{user_subscription_id}', 'UserController@user_subscriptions_payment_success')->name('user_subscriptions.payment-success');

    // Paypal payment
    Route::get('channel/subscriptions/payment-paypal','PaypalController@user_subscriptions_payment_by_paypal')->name('user_subscriptions.payment-paypal');

    // Paypal payment status
    Route::get('channel/subscriptions/paypal-status','PaypalController@user_subscriptions_payment_paypal_status')->name('user_subscriptions.payment-paypal-status');
    Route::get('channel/subscriptions/history', 'UserController@user_subscriptions_history')->name('user_subscriptions.history');

    /****************************STRIPE CONNECT**************************/
    Route::get('stripe/connect/account','StripeConnectController@account_page')->name('stripe.connect.page');
    Route::post('stripe/connect/create','StripeConnectController@account_create')->name('stripe.connect.create');
    Route::post('stripe/connect/deleteall','StripeConnectController@account_delete')->name('stripe.delete.account');
    Route::get('stripe/connect/refresh_url','StripeConnectController@refresh_url')->name('stripe.connect.refresh_url');
    Route::get('stripe/connect/return_url','StripeConnectController@return_url')->name('stripe.connect.return_url');
    Route::get('stripe/connect/external_account','StripeConnectController@externalAccount')->name('stripe.connect.external_account');
    Route::post('stripe/connect/external_account_create','StripeConnectController@externalAccountCreate')->name('stripe.connect.external_account.create');
    Route::get('stripe/connect/update_kyc','StripeConnectController@updateKYC')->name('stripe.connect.update_kyc');
    /****************************STRIPE CONNECT**************************/

});

 

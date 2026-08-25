<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Repositories\VideoTapeRepository as VideoRepo;
use App\Http\Requests;
use App\Helpers\Helper;
use App\Settings;
use App\User;
use App\Admin;
use Auth;
use DB;
use Validator;
use View;
use Setting;
use Exception;
use Log;
use App\UserPayment;
use App\LiveVideo;
use App\Viewer;
use App\LiveVideoPayment;
use App\WaitList;
use Carbon\Carbon;
use DateTime;
use DatePeriod;
use App\Traits\CategoriesTrait;
use DateInterval;

class PaymentHistoryController extends Controller {
  protected $UserAPI;
  use CategoriesTrait;

  public function __construct(UserApiController $API, Request $request)
  {
    if( !Auth::check() ) {
      return redirect( route( 'user.login.form' ) );
    }

    $this->apiKey = Setting::get('tokbox_key');
    $this->apiSecret = Setting::get('tokbox_secret');
    
    $this->UserAPI = $API;

    $this->middleware(['auth'], ['except' => [
      'master_login',
      'index',
      'single_video',
      'contact',
      'trending', 
      'channels', 
      'add_history', 
      'page_view', 
      'channel_list', 
      'watch_count', 
      'partialVideos', 
      'payment_mgmt_videos', 
      'forgot_password' ,
      'channel_videos',
      'categories_view',
      'categories_videos',
      'categories_channels',
      'custom_live_videos',
      'single_custom_live_video',
      'tags_videos',
      'all_categories',
      'category_videos',
      'sub_category_videos',
      'android_web_page',
      'live_videos',
      'broadcasting'

    ]]);

    $this->middleware(['verifyUser'], ['except' => [
      'forgot_password'
    ]]);

  }

  /***
    * Created by: Jaypal Raj
    * Description: Get history for the publisher paid by users who attended session with payment record
  ***/
  public function getpaid_history(Request $request)
  {
    // Get header categories
    $header_categories = $this->getHeaderCategories();

    $wallet_total = 0;

    // Get total wallet amount
    $allData = LiveVideoPayment::select('user_amount')->where( 'user_id', Auth::id() )->get()->toArray();

    if( count( $allData ) > 0 ) {
      $wallet_total = array_sum( array_column( $allData, 'user_amount' ) );
    }

    if( Auth::check() ) {
      $user = Auth::user();

      $today = date( 'Y-m-d H:i:s' );
      $todaystart = date( 'Y-m-d' );
      $today_history = $this->getPublisherHistroyByDates( $todaystart, $today );

      // Define array to store weeks data
      $weeks_history = array();
      
      // Get last and latest date from database to calculate weeks
      $allpayment = LiveVideoPayment::select('created_at')->where( 'user_id', $user->id )
      ->orderBy( 'created_at', 'DESC' )
      ->get()->toArray();

      if( count( $allpayment ) > 0 ) {

        // Get the latest date of payment
        $latest_date = date( 'm/d/Y', strtotime( $allpayment[0]['created_at'] ) );

        // Get last key of array
        end($allpayment);
        $last_key = key($allpayment);

        // Get the oldest date of payment
        $oldest_date = date( 'm/d/Y', strtotime( $allpayment[$last_key]['created_at'] ) );

        // find monday of oldest date
        // Check if the oldest date is monday? if yes then that date will be start date of week or else find last monday of oldest date
        if( date( "D", strtotime( $oldest_date ) ) == "Mon" ) {
          $monday_of_oldest_date = date( "Y-m-d", strtotime( $oldest_date ) );
        } else {
          $monday_of_oldest_date = date( "Y-m-d" ,strtotime( 'last monday', strtotime( $oldest_date ) ) );
        }

        // find sunday of latest date
        // Check if the latest date is sunday? if yes then that date will be end date of week or else find next sunday of latest date
        if( date( "D", strtotime( $latest_date ) ) == "Sun" ) {
          $sunday_of_latest_date = date( "Y-m-d", strtotime( $latest_date ) );
        } else {
          $sunday_of_latest_date = date( "Y-m-d" ,strtotime( 'next sunday', strtotime( $latest_date ) ) );
        }

        // Start of week date of oldest monday
        $oldest_monday = $monday_of_oldest_date;

        // End of week date of latest sunday
        $latest_sunday = $sunday_of_latest_date;

        // Get all dates between oldest monday and latest sunday
        $alldates = $this->displayDates($oldest_monday,$latest_sunday);

        // Split array by 7 to get week wise date array
        $weeks = array_chunk( $alldates, 7 );

        foreach ($weeks as $key => $value) {
          $week_amount = 0;
          for( $i = 0; $i < 7; $i++ ) {
            $weeks_history[$key]['start_date'] = date( "Y-m-d", strtotime( $value[0] ) );
            $weeks_history[$key]['end_date'] = date( "Y-m-d", strtotime( $value[6] ) );

            // get date wise paymemnt data
            $day_history = LiveVideoPayment::where( 'user_id', $user->id )
            ->whereDate( 'created_at', '=', $value[$i] )
            ->get()->toArray();

            $total_users = 0;
            $total_amount = 0;

            // check if payment history exists for given date
            if( count( $day_history ) > 0 ) {
              $total_amount = array_sum( array_column($day_history, 'user_amount') );
              $total_users = count( $day_history );
            }

            $week_amount += $total_amount;
            $weeks_history[$key]['week_amount'] = $week_amount;

            $weeks_history[$key]['data'][$i]['date'] = date( "d", strtotime( $value[$i] ) );
            $weeks_history[$key]['data'][$i]['total_amount'] = $total_amount;
            $weeks_history[$key]['data'][$i]['total_users'] = $total_users;
          }
        }
      }

      return view('frontend.user.history.publisher_payment_received_history')
      ->with('wallet_total', number_format( $wallet_total, 2 ) )
      ->with('today_history', $today_history)
      ->with('weekly', $weeks_history )
      ->with('header_categories', $header_categories);
    } else {
      return redirect( route('user.dashboard') )->with( 'flash_error', tr('something_error') );
    }
  }

  function displayDates($date1, $date2, $format = 'Y-m-d' )
  {
    $dates = array();
    $current = strtotime($date1);
    $date2 = strtotime($date2);
    $stepVal = '+1 day';
    while( $current <= $date2 ) {
      $dates[] = date($format, $current);
      $current = strtotime($stepVal, $current);
    }
    return $dates;
  }

  // paid for & received by payment history
  public function payment_history( Request $request )
  {
    if( Auth::check() ) {
      // Get header categories
      $header_categories = $this->getHeaderCategories();

      return view('frontend.user.history.subscriber_payment_made_history')
      ->with('header_categories', $header_categories )
      ;
    } else {
      return redirect( route('user.login.form') )->with('flash_error', tr('something_error') );
    }
  }

  // Get Paid for minutes data for user
  /*public function paid_for_minutes(Request $request)
  {
    // Get user id
    $user_id = Auth::id();

    $page_num = $request['page'];

    // number of records per page
    $no_of_records_per_page = 1;

    // Get Total records
    $total_records = LiveVideoPayment::where( 'live_video_viewer_id', $user_id )->get()->count();

    // Skip record from
    $offset = ( $page_num-1 ) * $no_of_records_per_page;

    // Find total number of pages from total records and limit per page
    $total_pages = ceil( $total_records / $no_of_records_per_page );

    $previous_page = $page_num - 1;
    $next_page = $page_num + 1;
    $adjacents = "2";
    $second_last =  $total_records == 0 ? 0 : $total_pages - 1;

    // Get paid for minutes data
    $paid_for_minutes = LiveVideoPayment::where( 'live_video_viewer_id', $user_id )
    ->orderBy( 'created_at', 'DESC' )
    ->skip($offset)->take($no_of_records_per_page)
    ->get()
    ->map( function($item) {

      // Get publisher's data
      $publisher = User::select( 'id', 'name', 'picture' )->where( 'id', $item->user_id )->first()->toArray();
      $item->publisher = $publisher;

      // Get call start time
      $WaitList = WaitList::select('id','start_time','que_status','is_compleat')->where([
        [ 'live_video_id', $item->live_video_id ],
        [ 'live_video_viewer_id', $item->live_video_viewer_id ]
      ])
      ->first()->toArray();
      $item->call_details = $WaitList;

      // convert minute number to format
      $hours = floor($item->minutes / 60);
      $min = $item->minutes - ($hours * 60);
      $second = 0;
      $item->minutes = sprintf("%02d:%02d:%02d", $hours, $min, $second );

      return $item;
    })
    ->toArray();

    // Store data to array
    $data['total_pages_pm'] = $total_pages;
    $data['current_page_pm'] = $page_num;
    $data['second_last_pm'] = $second_last;
    $data['previous_page_pm'] = $previous_page;
    $data['next_page_pm'] = $next_page;
    $data['adjacents_pm'] = $adjacents;
    $data['data'] = $paid_for_minutes;

    if( $request->ajax() ) {
      return response()->json([
        'error' => false,
        'data' => $data,
      ]);
    } else {
      return $data;
    }
  }*/

  // Get Received for minutes data for user
  /*public function received_for_minutes( Request $request )
  {
    // Get user id
    $user_id = Auth::id();

    // Get page
    $page_num = $request['page'];

    // number of records per page
    $no_of_records_per_page = 2;

    // Get Total records
    $total_records = LiveVideoPayment::where( 'user_id', $user_id )->get()->count();

    // Skip record from
    $offset = ( $page_num-1 ) * $no_of_records_per_page;

    // Find total number of pages from total records and limit per page
    $total_pages = ceil($total_records / $no_of_records_per_page);

    // Get paid for minutes data
    $received_for_minutes = LiveVideoPayment::where( 'user_id', $user_id )
    ->orderBy( 'created_at', 'DESC' )
    ->skip($offset)->take($no_of_records_per_page)
    ->get()
    ->map( function( $item ) {

        // convert minute number to format
        $hours = floor($item->minutes / 60);
        $min = $item->minutes - ($hours * 60);
        $second = 0;
        $item->minutes = sprintf("%02d:%02d:%02d", $hours, $min, $second );

        // Get subscriber's details
        $subscriber = User::select('id','name','picture')->where( "id", $item->live_video_viewer_id )->first()->toArray();
        $item->subscriber = $subscriber;

        // Get call start time
        $WaitList = WaitList::select('id','start_time','que_status','is_compleat')->where([
          [ 'live_video_id', $item->live_video_id ],
          [ 'live_video_viewer_id', $item->live_video_viewer_id ]
        ])
        ->first()->toArray();
        $item->call_details = $WaitList;

        return $item;
    })
    ->toArray();

    // Store data to array
    $data['current_page'] = $page_num;
    $data['total_pages'] = $total_pages;
    $data['data'] = $received_for_minutes;

    if( $request->ajax() ) {
      return response()->json([
        'error' => false,
        'data' => $data
      ]);
    } else {
      return $data;
    }
  }*/

  // get history by week dates from week click
  public function getpaidHistoryByWeek( Request $request )
  {
    $user = Auth::user();

    $dates = explode(":", $request['dates'] );

    // Get all dates between oldest monday and latest sunday
    $alldates = $this->displayDates( $dates[0], $dates[1] );
    // echo "<pre>";print_r( $alldates );die;

    $weeks_history = array();
    $weeks_history['date_range'] = date( "M d", strtotime( $dates[0] ) ).' - '.date( "M d", strtotime( $dates[1] ) );

    $week_amount = 0;
    $week_online_time = 0;
    $week_calls = 0;
    for( $i = 0; $i < 7; $i++ ) {

      // get date wise paymemnt data
      $day_history = LiveVideoPayment::where( 'user_id', $user->id )
      ->whereDate( 'created_at', '=', $alldates[$i] )
      ->get()->toArray();

      $total_users = 0;
      $total_amount = 0;
      $total_time = 0;
      $total_call = 0;

      // check if payment history exists for given date
      if( count( $day_history ) > 0 ) {
        $total_amount = array_sum( array_column($day_history, 'user_amount') );
        $total_time = array_sum( array_column($day_history, 'minutes') );
        $total_users = count( $day_history );
        $total_call = count( $day_history );
      }

      $week_amount += $total_amount;
      $week_online_time += $total_time;
      $week_calls += $total_call;

      $weeks_history['data'][$i]['date'] = date( "d D", strtotime( $alldates[$i] ) );
      $weeks_history['data'][$i]['total_amount'] = $total_amount;
      $weeks_history['data'][$i]['total_users'] = $total_users;
    }

    $weeks_history['week_amount'] = number_format( $week_amount, 2 );
    $weeks_history['week_calls'] = $week_calls;
    $weeks_history['week_online_time'] = $this->hoursandmins( $week_online_time );

    return response()->json([
      'error' => false,
      'data' => $weeks_history
    ]);
  }

  public function getPublisherHistroyByDates( $start_date, $end_date )
  {
    $user = Auth::user();

    $data = LiveVideoPayment::select('id','live_video_id','live_video_viewer_id','amount','user_amount','currency','minutes','created_at')->where( 'user_id', $user->id )
    ->whereBetween( 'created_at', [ $start_date, $end_date ] )
    ->get()
    ->map( function( $item ) {

      $item->viewer = array();

        // Get viewer details
      $viewer = User::select('id','name','picture','is_admin_verified')->where( 'id', $item->live_video_viewer_id )->first();
      if( $viewer->count() > 0 ) {

          // Get call start time from wait list table
        $waiting_list = WaitList::select('id','start_time')->where([
          [ 'live_video_id', $item->live_video_id ],
          [ 'live_video_viewer_id', $viewer->id ]
        ])->first();

        $viewer->start_time = $waiting_list->start_time;
        $item->viewer = $viewer->toArray();
      }
      return $item;
    })->toArray();

    return $data;
  }

  public function hoursandmins($time, $format = '%dhrs %dmin')
  {
    if ($time < 1) {
      return;
    }
    $hours = floor($time / 60);
    $minutes = ($time % 60);
    return sprintf($format, $hours, $minutes);
  }

  // Get paid for minutes data for datatable
  public function listingPFM( Request $request )
  {
    $user_id = Auth::id();

    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");
    
    // Get paid for minutes data
    $paid_for_minutes = LiveVideoPayment::where( 'live_video_viewer_id', $user_id )
    ->orderBy( 'created_at', 'DESC' )
    ->get()
    ->map( function($item) {

      // Get publisher's data
      $publisher = User::select( 'id', 'name', 'picture', 'is_admin_verified' )->where( 'id', $item->user_id )->first()->toArray();
      $item->publisher = $publisher;

      // Get call start time
      $WaitList = WaitList::select('id','start_time','que_status','is_compleat')->where([
        [ 'live_video_id', $item->live_video_id ],
        [ 'live_video_viewer_id', $item->live_video_viewer_id ]
      ])
      ->first()->toArray();
      $item->call_details = $WaitList;

      // convert minute number to format
      $hours = floor($item->minutes / 60);
      $min = $item->minutes - ($hours * 60);
      $second = 0;
      $item->minutes = sprintf("%02d:%02d:%02d", $hours, $min, $second );

      return $item;
    })
    ->toArray();

    // echo "<pre>";print_r( $paid_for_minutes );die;

    $data = array();

    foreach($paid_for_minutes as $key => $value) {

      $profile_path = $value['publisher']['picture'] != '' ? $value['publisher']['picture'] : asset('placeholder.png');

      $profile = '<img src="'.$profile_path.'" alt="" class="img-fluid">';

      $publisher_name = $value['publisher']['name'];

      if( $value['publisher']['is_admin_verified'] ) {
        $publisher_name .= ' <img src="'.asset("uploads/verified-user.png").'" class="blue-tick">';
      }

      $data[] = array(
        $profile,
        $publisher_name,
        date( "D d, y", strtotime( $value['created_at'] ) ),
        $value['minutes'],
        '$'.number_format( $value['amount'], 2 )
      );
    }

    $output = array(
      "draw" => $draw,
      "recordsTotal" => count($data),
      "recordsFiltered" => count($data),
      "data" => $data
    );

    echo json_encode($output);
    exit();
  }

  // Get received for minutes data for datatable
  public function listingRFM( Request $request )
  {
    $user_id = Auth::id();

    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");
    
    // Get received for minutes data
    $received_for_minutes = LiveVideoPayment::where( 'user_id', $user_id )
    ->orderBy( 'created_at', 'DESC' )
    ->get()
    ->map( function( $item ) {

        // convert minute number to format
        $hours = floor($item->minutes / 60);
        $min = $item->minutes - ($hours * 60);
        $second = 0;
        $item->minutes = sprintf("%02d:%02d:%02d", $hours, $min, $second );

        // Get subscriber's details
        $subscriber = User::select('id','name','picture','is_admin_verified')->where( "id", $item->live_video_viewer_id )->first()->toArray();
        $item->subscriber = $subscriber;

        // Get call start time
        $WaitList = WaitList::select('id','start_time','que_status','is_compleat')->where([
          [ 'live_video_id', $item->live_video_id ],
          [ 'live_video_viewer_id', $item->live_video_viewer_id ]
        ])
        ->first()->toArray();
        $item->call_details = $WaitList;

        return $item;
    })
    ->toArray();

    // echo "<pre>";print_r( $received_for_minutes );die;

    $data = array();

    foreach($received_for_minutes as $key => $value) {

      $profile_path = $value['subscriber']['picture'] != '' ? $value['subscriber']['picture'] : asset('placeholder.png');

      $profile = '<img src="'.$profile_path.'" alt="" class="img-fluid">';

      $subscriber_name = $value['subscriber']['name'];

      if( $value['subscriber']['is_admin_verified'] ) {
        $subscriber_name .= ' <img src="'.asset("uploads/verified-user.png").'" class="blue-tick">';
      }

      $data[] = array(
        $profile,
        $subscriber_name,
        date( "D d, y", strtotime( $value['created_at'] ) ),
        $value['minutes'],
        '$'.number_format( $value['amount'], 2 )
      );
    }

    $output = array(
      "draw" => $draw,
      "recordsTotal" => count($data),
      "recordsFiltered" => count($data),
      "data" => $data
    );

    echo json_encode($output);
    exit();
  }
}
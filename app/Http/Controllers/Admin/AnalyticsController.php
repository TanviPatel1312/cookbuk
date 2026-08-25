<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Requests;
use App\Admin;
use App\User;
use App\Settings;
use App\Helpers\Helper;
use Validator;
use Auth;
use Setting;
use Log;
use DB;
use Exception;
use App\Traits\DatatablTrait;
use File;
use App\Ads;
use App\Occupation;
use App\Country;
use App\LiveVideo;
use App\LiveVideoPayment;
use App\WaitList;

class AnalyticsController extends Controller {
  use DatatablTrait;

  public function __construct()
  {
    $this->middleware('admin');
  }

  // Redirect to users live page
  public function users_streaming_page()
  {
    $data['title'] = "Live Users Streaming";
    return view( 'admin.analytics.users_streaming.index', $data );
  }

  // Get live users streaming data
  public function users_streaming_data( Request $request )
  {
    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");
    
    // Get live users streaing
    $live_users = LiveVideo::where( 'is_streaming', 1 )
    ->orderBy( 'created_at', 'DESC' )
    ->get()
    ->toArray();

    $data = array();

    foreach( $live_users as $key => $value) {

      $user = User::select('id','name','email','occupation','country','picture')->where( 'id', $value['user_id'] )
      ->get()
      ->map( function( $item ) {

        $item->user_profile = '<img class="img-fluid admin-thumb-img" src="'.$item->picture.'" alt="No Image">';

        $item->user_category = '';

        $category = Occupation::find( $item->occupation )->toArray();
        if( count( $category ) > 0 ) {
          $item->user_category = $user_category = '<small class="label label-primary">'.$category['name'].'</small>';
        }

        $item->user_country = '';

        $country = Country::find( $item->country )->toArray();
        if( count( $country ) > 0 ) {
          $item->user_country = '<small class="label label-success">'.$country['name'].'</small>';
        }

        return $item;
      })
      ->toArray();      

      $data[] = array(
        $user[0]['user_profile'],
        ucfirst( $user[0]['name'] ),
        $user[0]['email'],
        $user[0]['user_category'],
        $user[0]['user_country']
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

  // Redirect to users watching live streaming page
  public function users_watching_streaming_page()
  {
    $data['title'] = "Users Watching Live Streaming";
    return view( 'admin.analytics.users_watching_stream.index', $data );
  }

  // Get users watching live streaming data
  public function users_watching_streaming_data( Request $request )
  {

    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");
    
    // Get user watching live streaming
    $users_watching_live_stream = WaitList::where([
      [ 'que_status', 0 ],
      [ 'is_compleat', 0 ],
      [ 'ad_complete', 1 ],
    ])
    ->orderBy( 'created_at', 'DESC' )
    ->get()
    ->toArray();
    // echo "<pre>";print_r( $users_watching_live_stream );die;

    $data = array();

    foreach( $users_watching_live_stream as $key => $value) {

      $user = User::select('id','name','email','occupation','country','picture')->where( 'id', $value['live_video_viewer_id'] )
      ->get()
      ->map( function( $item ) {

        $item->user_profile = '<img class="img-fluid admin-thumb-img" src="'.$item->picture.'" alt="No Image">';

        $item->user_category = '';

        $category = Occupation::find( $item->occupation )->toArray();
        if( count( $category ) > 0 ) {
          $item->user_category = $user_category = '<small class="label label-primary">'.$category['name'].'</small>';
        }

        $item->user_country = '';

        $country = Country::find( $item->country )->toArray();
        if( count( $country ) > 0 ) {
          $item->user_country = '<small class="label label-success">'.$country['name'].'</small>';
        }

        return $item;
      })
      ->toArray();

      $host_name = '';
      $host = User::find( $value['user_id'] )->toArray();
      if( count( $host ) > 0 ) {
        $host_name = $host['name'].'( '.$host['email']. ' )';
      }

      $data[] = array(
        $user[0]['user_profile'],
        ucfirst( $user[0]['name'] ),
        $user[0]['email'],
        $user[0]['user_category'],
        $user[0]['user_country'],
        $host_name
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

  // Redirect to payments per country page
  public function payments_per_country_page()
  {
    $data['title'] = "Payments Per Country";
    return view( 'admin.analytics.payments_per_country.index', $data );
  }

  // Get payments per country data
  public function payments_per_country_data( Request $request )
  {
    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");

    $payment_per_country = DB::table('live_video_payments as lvp')
    ->join('users as u', 'u.id', '=', 'lvp.live_video_viewer_id')
    ->join('countries as c', 'c.id', '=', 'u.country')
    ->select( DB::raw('sum(lvp.amount) as total_amount'), 'c.name')
    ->groupBy( 'c.name' )
    ->orderBy( 'c.name', 'ASC' )
    ->get();

    $data = array();

    foreach( $payment_per_country as $key => $value) {
      $data[] = array(
        '<small class="label label-success">'.$value->name.'</small>',
        '<strong>$'.$value->total_amount.'</strong>'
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

  // Redirect to top earners page
  public function top_earners_page()
  {
    $data['title'] = "Top Earners";
    return view( 'admin.analytics.top_earners.index', $data );
  }

  // Get top earners data
  public function top_earners_data( Request $request )
  {

    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");
    
    // Get user watching live streaming
    $top_earners = DB::table('live_video_payments as lvp')
    ->join('users as u', 'u.id', '=', 'lvp.user_id')
    ->join('countries as c', 'c.id', '=', 'u.country')
    ->select( DB::raw('sum(lvp.user_amount) as total_amount'), 'u.id','u.name','u.email','u.picture','u.occupation','u.country')
    ->groupBy( 'lvp.user_id' )
    ->orderBy( 'total_amount', 'DESC' )
    ->get();
    // echo "<pre>";print_r( $top_earners );die;

    $data = array();

    foreach( $top_earners as $key => $value) {

      $user_category = '';
      $category = Occupation::find( $value->occupation )->toArray();
      if( count( $category ) > 0 ) {
        $user_category = '<small class="label label-primary">'.$category['name'].'</small>';
      }

      $user_country = '';
      $country = Country::find( $value->country )->toArray();
      if( count( $country ) > 0 ) {
        $user_country = '<small class="label label-success">'.$country['name'].'</small>';
      }

      $user_profile = '<img class="img-fluid admin-thumb-img" src="'. $value->picture .'" alt="No Image">';

      $data[] = array(
        $user_profile,
        ucfirst( $value->name ),
        $value->email,
        $user_category,
        $user_country,
        '<strong>$'.number_format( $value->total_amount, 2 ).'</strong>'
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

  // Redirect to top categories page
  public function top_categories_page()
  {
    $data['title'] = "Top Categories";
    return view( 'admin.analytics.top_categories.index', $data );
  }

  // Get top categories data
  public function top_categories_data( Request $request )
  {
    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");
    
    // Get user watching live streaming
    $top_categories = DB::table('live_video_payments as lvp')
    ->join('users as u', 'u.id', '=', 'lvp.live_video_viewer_id')
    ->join('occupations as o', 'o.id', '=', 'u.occupation')
    ->select( DB::raw( 'count( lvp.id ) as total_viewers'), 'o.id', 'o.name' )
    ->groupBy( 'o.id' )
    ->orderBy( 'total_viewers', 'DESC' )
    ->get();

    $data = array();

    foreach( $top_categories as $key => $value) {

      $user_category = '<small class="label label-primary">'.$value->name.'</small>';
      $viewers = '<strong>'.$value->total_viewers.'</strong>';

      $data[] = array(
        $user_category,
        $viewers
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

  // Redirect to country users streaming from page
  public function country_users_streaming_from_page()
  {
    $data['title'] = "Country Users Streaming From";
    return view( 'admin.analytics.country_users_streaming_from.index', $data );
  }

  // Get country users streaming from data
  public function country_users_streaming_from_data( Request $request )
  {
    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");

    $country_users_streaming_from = DB::table('live_videos as lv')
    ->join('users as u', 'u.id', '=', 'lv.user_id')
    ->join('countries as c', 'c.id', '=', 'u.country')
    ->join('occupations as o', 'o.id', '=', 'u.occupation')
    ->select( 'u.id','u.name','u.email','u.picture','o.name as category','c.name as country_name', DB::raw( 'count( lv.id ) as streamed_for'))
    ->groupBy( 'lv.user_id' )
    ->orderBy( 'country_name', 'ASC' )
    ->get();
    // echo "<pre>";print_r( $country_users_streaming_from );die;

    $data = array();

    foreach( $country_users_streaming_from as $key => $value) {

      $user_category = '<small class="label label-primary">'.$value->category.'</small>';
      $user_country = '<small class="label label-success">'.$value->country_name.'</small>';
      $user_profile = '<img class="img-fluid admin-thumb-img" src="'.$value->picture.'" alt="No Image">';

      $data[] = array(
        $user_country,
        $user_profile,
        ucwords( $value->name ),
        $value->email,
        $user_category,
        $value->streamed_for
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

  // Redirect to country users watching from page
  public function country_users_watching_from_page()
  {
    $data['title'] = "Country Users Watching From";
    return view( 'admin.analytics.country_users_watching_from.index', $data );
  }

  // Get country users watching from data
  public function country_users_watching_from_data( Request $request )
  {
    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");

    $country_users_watching_from = DB::table('wait_lists as wl')
    ->join('users as u', 'u.id', '=', 'wl.live_video_viewer_id')
    ->join('countries as c', 'c.id', '=', 'u.country')
    ->select( 'c.name as country_name', DB::raw( 'count( wl.live_video_viewer_id ) as viewers') )
    ->groupBy( 'c.id' )
    ->orderBy( 'viewers', 'DESC' )
    ->get();
    // echo "<pre>";print_r( $country_users_watching_from );die;

    $data = array();

    foreach( $country_users_watching_from as $key => $value) {

      $user_country = '<small class="label label-success">'.$value->country_name.'</small>';

      $data[] = array(
        $user_country,
        $value->viewers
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

  // Redirect to earning page
  public function earning_daily_page()
  {
    $data['title'] = "Earning";
    return view( 'admin.analytics.earning.daily', $data );
  }

  // Get earning data
  public function earning_data( Request $request )
  {
    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");
    $start_date = $request->start_date;
    $end_date = $request->end_date;

    $earning_daily = DB::table('live_video_payments as lvp')
    ->join('users as u', 'u.id', '=', 'lvp.user_id')
    ->join('countries as c', 'c.id', '=', 'u.country')
    ->join('occupations as o', 'o.id', '=', 'u.occupation')
    ->select( 'u.id','u.name','u.email','u.picture','o.name as category','c.name as country_name', 'lvp.payment_id', 'lvp.payment_mode', 'lvp.amount', 'lvp.admin_amount', 'lvp.user_amount', 'lvp.currency', 'lvp.created_at' )
    ->whereDate( 'lvp.created_at', '>=', $start_date )
    ->whereDate( 'lvp.created_at', '<=', $end_date )
    ->orderBy( 'lvp.created_at', 'DESC' )
    ->get();
    // echo "<pre>";print_r( $earning_daily );die;

    $data = array();

    foreach( $earning_daily as $key => $value) {

      /*$user_category = '<small class="label label-primary">'.$value->category.'</small>';
      $user_country = '<small class="label label-success">'.$value->country_name.'</small>';*/

      $data[] = array(
        $value->created_at,
        ucwords( $value->name ),
        $value->email,
        $value->payment_id,
        number_format( $value->amount, 2 ),
        number_format( $value->admin_amount, 2 ),
        number_format( $value->user_amount, 2 ),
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

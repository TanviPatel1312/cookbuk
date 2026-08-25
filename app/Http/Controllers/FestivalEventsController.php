<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Repositories\VideoTapeRepository as VideoRepo;
use App\Http\Requests;
use App\Helpers\Helper;
use App\User;
use App\SessionWishlist;
use App\Festivals;
use App\LiveVideo;
use App\WaitList;
use Auth;
use DB;
use Validator;
use View;
use Setting;
use Exception;
use Log;
use Carbon\Carbon;
use DateTime;
use App\Traits\CategoriesTrait;

class FestivalEventsController extends Controller {
    protected $UserAPI;
    protected $Paypal;
    use CategoriesTrait;

    public function __construct(UserApiController $API, Request $request)
    {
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

    // Go to festival events listing page
    public function index()
    {
        if( !Auth::check() ) {
            return redirect( route('user.login.form') );
        }

        $header_categories = $this->getHeaderCategories();

        $condition = [
            [ 'is_active', 1 ],
            [ 'is_deleted', 0 ]
        ];

        $festivals = $this->getFestivalsByCondition( $condition );

        return view('frontend.festival.festivals')
            ->with( 'festivals', $festivals )
            ->with( 'header_categories', $header_categories );
    }

    // Go to festival's event listing page
    public function detailPage( $festival_id )
    {
        if( !Auth::check() ) {
            return redirect( route('user.login.form') );
        }

        $header_categories = $this->getHeaderCategories();

        $user_timezone = Auth::user()->timezone;
        //date_default_timezone_set( $user_timezone );

        // Get festival data
        $festival = Festivals::where( "unique_id", $festival_id )->first();

        $condition = [
            [ 'u.id', '!=', Auth::id() ],
            [ 'lv.session_date', '>=', date( "Y-m-d" ) ],
            [ 'lv.festival_id', $festival->id ],
            [ 'lv.is_one_to_many', 1 ]
        ];

        $event_details = DB::table( 'live_videos as lv' )
            ->join('users as u', 'u.id', '=', 'lv.user_id')
            ->join('occupations as o', 'o.id', '=', 'u.occupation')
            ->select( 'lv.id as event_id', 'lv.unique_id', 'lv.title', 'lv.session_date', 'lv.start_time', 'lv.end_time', 'lv.total_user_join', 'lv.is_featured_event', 'lv.amount','lv.timezone', 'lv.description', DB::raw('CONCAT(lv.session_date, " ", lv.end_time ) AS session_end_time'), 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
            ->where( $condition )
            ->orderBy( 'session_date', 'ASC' )
            ->orderBy( 'u.id', 'ASC' )
            ->get();

        $events = json_decode( json_encode( $event_details ), true );
        // echo "<pre>";print_r( $events );die;
        //dd($events);
        $cnt = 0;
        $temp = array();
        foreach( $events as $key => $value ) {

            $start_time = date( "Y-m-d H:i:s", strtotime( $value['session_date']." ".$value['start_time'] ) );
            $end_time = date( "Y-m-d H:i:s", strtotime( $value['session_date']." ".$value['end_time'] ) );

            $new_start_time=Carbon::createFromFormat('Y-m-d H:i:s', $start_time, $value['timezone'])
                ->setTimezone($user_timezone)->format('Y-m-d H:i:s');
            $new_date=Carbon::createFromFormat('Y-m-d H:i:s', $start_time, $value['timezone'])
                ->setTimezone($user_timezone)->format('d M Y');
            $new_end_time=Carbon::createFromFormat('Y-m-d H:i:s', $end_time, $value['timezone'])
                ->setTimezone($user_timezone)->format('Y-m-d H:i:s');


            /*if( $value['session_end_time'] < date( "Y-m-d H:i:s" ) ) {
              continue;
            }*/

            if ( $new_end_time < date("Y-m-d H:i:s") ) {
                continue;
            }

            $events[$key]['name'] = ucwords( $value['name'] );
            $events[$key]['title'] = ucwords( $value['title'] );
            //$events[$key]['session_date'] = date( 'd M Y', strtotime( $value['session_date'] ) );
            $events[$key]['session_date'] = $new_date;
            //$events[$key]['session_date'] = date( 'd M Y', strtotime( $value['session_date'] ) );
            $events[$key]['amount'] = number_format( $value['amount'], 2 );
            $events[$key]['url'] = url( 'groupsession/publisher-sessions' ).'/'.$value['user_unique_id'].'?unique_id='.$value['unique_id'];
            $events[$key]['view_url'] = url( 'festival-events/view' ).'/'.$value['unique_id'];

            // Get number of users joined the session
            $events[$key]['userjoined'] = WaitList::where( 'live_video_id', $value['event_id'] )->get()->count();

            // Get number of users wish listed the session
            $events[$key]['user_wishlisted'] = SessionWishlist::where( 'session_id', $value['event_id'] )->get()->count();

            // Check if session is added to wishlist
            $events[$key]['added_to_wishlist'] = 0;

            $events[$key]['is_admin_verified'] = $value['is_admin_verified'];

            $is_saved = SessionWishlist::where([
                [ 'session_id', $value['event_id'] ],
                [ 'user_id', Auth::id() ]
            ])->first();

            if( !empty( $is_saved ) ) {
                $events[$key]['added_to_wishlist'] = 1;
            }

            $temp[$cnt] = $events[$key];
            $cnt++;
        }

        // echo "<pre>";print_r($temp);die;
        $all_dates = array_unique( array_column( $temp, 'session_date' ) );

        $festival_events = array();

        $cnt = 0;
        foreach ($all_dates as $key => $value) {
            $festival_events[$cnt]['date'] = $value;
            $festival_events[$cnt]['events'] = $this->search( $temp, 'session_date', $value );
            $cnt++;
        }

        return view('frontend.festival.festival_events')
            ->with( 'festival', $festival )
            ->with( 'festival_events', $festival_events )
            ->with( 'header_categories', $header_categories )
            ->with('user_timezone',$user_timezone);
    }

    // Go to festival single event view page
    public function viewEvent( $event_id )
    {
        if( !Auth::check() ) {
            return redirect( route('user.login.form') );
        }

        $header_categories = $this->getHeaderCategories();

        $user_timezone = Auth::user()->timezone;

        $condition = [
            [ 'u.id', '!=', Auth::id() ],
            [ 'lv.unique_id', $event_id ],
            [ 'lv.is_one_to_many', 1 ]
        ];

        $event_details = DB::table( 'live_videos as lv' )
            ->join('users as u', 'u.id', '=', 'lv.user_id')
            ->join('occupations as o', 'o.id', '=', 'u.occupation')
            ->select( 'lv.id as event_id', 'lv.unique_id', 'lv.title', 'lv.session_date', 'lv.start_time', 'lv.end_time', 'lv.total_user_join', 'lv.is_featured_event', 'lv.amount','lv.timezone', 'lv.description', 'lv.festival_id', 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
            ->where( $condition )
            ->orderBy( 'session_date', 'ASC' )
            ->orderBy( 'u.id', 'ASC' )
            ->get();

        $events = json_decode( json_encode( $event_details ), true );

        foreach( $events as $key => $value ) {
            $start_time = date( "Y-m-d H:i:s", strtotime( $value['session_date']." ".$value['start_time'] ) );
            $end_time = date( "Y-m-d H:i:s", strtotime( $value['session_date']." ".$value['end_time'] ) );

            $new_start_time=Carbon::createFromFormat('Y-m-d H:i:s', $start_time, $value['timezone'])
                ->setTimezone($user_timezone)->format('H:i:s');
            $new_date=Carbon::createFromFormat('Y-m-d H:i:s', $start_time, $value['timezone'])
                ->setTimezone($user_timezone)->format('d M Y');
            $new_end_time=Carbon::createFromFormat('Y-m-d H:i:s', $end_time, $value['timezone'])
                ->setTimezone($user_timezone)->format('H:i:s');

            $events[$key]['name'] = ucwords( $value['name'] );
            $events[$key]['title'] = ucwords( $value['title'] );
            //$events[$key]['session_date'] = date( 'd M Y', strtotime( $value['session_date'] ) );
            $events[$key]['session_date'] = $new_date;
            $events[$key]['start_time'] = date( "h:i A", strtotime( $new_start_time));
            $events[$key]['end_time'] = date( "h:i A", strtotime( $new_end_time));
            $events[$key]['amount'] = number_format( $value['amount'], 2 );
            $events[$key]['url'] = url( 'groupsession/publisher-sessions' ).'/'.$value['user_unique_id'].'?unique_id='.$value['unique_id'];

            // Get number of users joined the session
            $events[$key]['userjoined'] = WaitList::where( 'live_video_id', $value['event_id'] )->get()->count();

            // Get number of users wish listed the session
            $events[$key]['user_wishlisted'] = SessionWishlist::where( 'session_id', $value['event_id'] )->get()->count();

            // Check if session is added to wishlist
            $events[$key]['added_to_wishlist'] = 0;

            $events[$key]['is_admin_verified'] = $value['is_admin_verified'];

            $is_saved = SessionWishlist::where([
                [ 'session_id', $value['event_id'] ],
                [ 'user_id', Auth::id() ]
            ])->first();

            if( !empty( $is_saved ) ) {
                $events[$key]['added_to_wishlist'] = 1;
            }

            // Get festival data
            $festival = Festivals::where( "id", $value['festival_id'] )->first();
            $events[$key]['festival'] = $festival->toArray();
        }

        // echo "<pre>";print_r( $events[0] );die;

        return view('frontend.festival.event_details')
            ->with( 'event', $events[0] )
            ->with( 'header_categories', $header_categories );
    }

    // Go to festival events calendar page
    public function calendarView()
    {
        $header_categories = $this->getHeaderCategories();

        date_default_timezone_set( Auth::user()->timezone );

        $condition = [
            [ 'is_active', 1 ],
            [ 'is_deleted', 0 ],
            [ 'end_date', '>=', date( "Y-m-d" ) ]
        ];

        $festivals = $this->getFestivalsByCondition( $condition );

        $temp = array();

        if( count( $festivals ) > 0 ) {
            $cnt = 0;
            foreach( $festivals as $key => $value ) {
                $temp[$cnt] = array
                (
                    "title" => $value['title'],
                    "id" => $value['id'],
                    "start" => $value['start_date'],
                    "end" => $value['end_date'],
                    "color" => '#801C7E',
                    "url" => $value['card_url']
                );

                $cnt++;
            }
        }

        return view('frontend.festival.calendar')
            ->with( 'session_array', $temp )
            ->with( 'header_categories', $header_categories );
    }

    // Filter events by username
    public function searchByName( Request $request )
    {
        $term = $request['term'];

        $data = array();

        $condition = array
        (
            'is_active' => 1,
            'is_deleted' => 0
        );

        $festivals = $this->getFestivalsByCondition( $condition, $term );

        if( count( $festivals ) > 0 ) {
            return response()->json([
                'error' => false,
                'data' => $festivals
            ]);
            exit;
        } else {
            return response()->json([
                'error' => true,
                'data' => array(),
                'message' => "No festivals found!"
            ]);
            exit;
        }
    }

    // Get events by condition
    private function getFestivalsByCondition( $condition, $term='', $category_ids='' )
    {
        $data = array();

        $festivals = Festivals::where( $condition )
            ->whereRaw("title like '%".$term."%' ")
            ->orderBy( 'title', 'ASC' )
            ->get()
            ->toArray();

        $user_timezone = Auth::user()->timezone;
        date_default_timezone_set( $user_timezone );

        foreach( $festivals as $key => $value ) {

            $festivals[$key]['title'] = ucwords( $value['title'] );
            $festivals[$key]['dates'] = date( "d M Y", strtotime( $value['start_date'] ) ).' - '.date( "d M Y", strtotime( $value['end_date'] ) );
            $festivals[$key]['card_url'] = "javascript:void(0)";
            $festivals[$key]['card_class'] = "festival-card";

            // check if festival has event
            $has_events = LiveVideo::select('*', DB::raw('CONCAT(session_date, " ", end_time ) AS session_end_time'))->where([
                [ "festival_id", $value['id'] ],
                [ 'is_one_to_many', 1 ],
                [ 'session_date', '>=', date( "Y-m-d" ) ],
                [ 'user_id', '!=', Auth::id() ]
            ])->get()->toArray();

            $event_count = array();

            if( count( $has_events ) > 0 ) {
                foreach( $has_events as $ky => $val ) {
                    if( $val['session_end_time'] < date( "Y-m-d H:i:s" ) ) {
                        continue;
                    } else {
                        $event_count[] = $val;
                    }
                }
            }

            $festivals[$key]['event_cnt'] = count( $event_count );

            if( count( $event_count ) > 0 ) {
                $festivals[$key]['card_url'] = route( 'user.festivalEventsDetails', $value['unique_id'] );
                $festivals[$key]['card_class'] = "";
            }
        }

        return $festivals;
    }

    private function search( $array, $key, $value )
    {
        $results = array();

        if (is_array($array)) {
            if (isset($array[$key]) && $array[$key] == $value) {
                $results[] = $array;
            }

            foreach ($array as $subarray) {
                $results = array_merge($results, $this->search($subarray, $key, $value));
            }
        }

        return $results;
    }
}
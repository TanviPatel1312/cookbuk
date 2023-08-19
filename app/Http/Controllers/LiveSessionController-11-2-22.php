<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Repositories\VideoTapeRepository as VideoRepo;
use App\Http\Requests;
use App\Helpers\Helper;
use App\Settings;
use App\User;
use App\Wishlist;
use App\Page;
use App\Flag;
use App\Admin;
use Auth;
use DB;
use Illuminate\Support\Facades\Crypt;
use Validator;
use View;
use Setting;
use Exception;
use App\ChatMessage;
use Log;
use App\PayPerView;
use App\Card;
use App\BannerAd;
use App\Subscription;
use App\Channel;
use App\VideoTape;
use App\VideoTapeImage;
use App\Repositories\CommonRepository as CommonRepo;
use App\ChannelSubscription;
use App\UserPayment;
use App\Category;
use App\VideoTapeTag;
use App\Tag;
use App\LiveVideo;
use App\Viewer;
use App\LiveVideoPayment;
use App\UserSubscription;
use App\UserSubscriptionPayment;
use OpenTok\OpenTok;
use OpenTok\MediaMode;
use OpenTok\ArchiveMode;
use OpenTok\Role;
use OpenTok\Archive;
use OpenTok\Session;
use OpenTok\OutputMode;
use App\StoreSessions;
use App\Occupation;
use App\State;
use App\City;
use App\Country;
use App\WaitList;
use Carbon\Carbon;
use DateTime;
use App\Traits\CategoriesTrait;
use App\SessionWishlist;

class LiveSessionController extends Controller {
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

    // Go to featured events listing page
    public function index()
    {
        if( !Auth::check() ) {
            return redirect( route('user.login.form') );
        }

        $header_categories = $this->getHeaderCategories();

        $user_timezone = Auth::user()->timezone;

        $condition = array
        (
            'lv.is_featured_event' => 0,
            'lv.is_one_to_many' => 1
        );

        $events = $this->getEventsByCondition($user_timezone,$condition, '', '' );

        //dd($events);

        $sel_categories = '';

        if( count( $events ) > 0 ) {
            $get_sel_categories = array_column( $events, 'sel_categories' );
            $sel_categories = $get_sel_categories[0];
        }
        // echo "<pre>";print_r( $sel_categories );die;

        // Get all categories for filter
        $all_categories = Occupation::select( 'id', 'name' )->where( 'status', 1 )->get()->toArray();
        // echo "<pre>";print_r( $all_categories );die;

        return view('frontend.live_sessions.sessions')
            ->with( 'events', $events )
            ->with( 'all_categories', $all_categories )
            ->with( 'sel_categories', $sel_categories )
            ->with( 'header_categories', $header_categories );
    }

    // Go to featured event details page
    public function detailPage( $event_id )
    {
        if( !Auth::check() ) {
            return redirect( route('user.login.form') );
        }

        $header_categories = $this->getHeaderCategories();
        $user_timezone = Auth::user()->timezone;

        $condition = [
            [ 'u.id', '!=', Auth::id() ],
            [ 'lv.session_date', '>=', date( "Y-m-d" ) ],
            [ 'lv.unique_id', $event_id ],
            [ 'lv.is_one_to_many', 1 ],
        ];

        $event_details = DB::table( 'live_videos as lv' )
            ->join('users as u', 'u.id', '=', 'lv.user_id')
            ->join('occupations as o', 'o.id', '=', 'u.occupation')
            ->select( 'lv.id as event_id', 'lv.video_url', 'lv.unique_id', 'lv.title', 'lv.session_date', 'lv.start_time', 'lv.end_time', 'lv.total_user_join', 'lv.is_featured_event', 'lv.amount', 'lv.description', 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
            ->where( $condition )
            ->orderBy( 'category_name', 'ASC' )
            ->orderBy( 'u.id', 'ASC' )
            ->get();

        $events = json_decode( json_encode( $event_details ), true );

        foreach( $events as $key => $value ) {
            $events[$key]['name'] = ucwords( $value['name'] );
            $events[$key]['title'] = ucwords( $value['title'] );
            $events[$key]['session_date'] = date( 'd M Y', strtotime( $value['session_date'] ) );
            $events[$key]['amount'] = number_format( $value['amount'], 2 );
            $events[$key]['url'] = url( 'groupsession/publisher-sessions' ).'/'.$value['user_unique_id'].'?unique_id='.$value['unique_id'];

            // Get number of users joined the session
            $events[$key]['userjoined'] = WaitList::where( 'live_video_id', $value['event_id'] )->get()->count();

            // Get number of users wish listed the session
            $events[$key]['user_wishlisted'] = SessionWishlist::where( 'session_id', $value['event_id'] )->get()->count();
            $events[$key]['video_url'] = $value['video_url'] != '' ? $value['video_url'] : "";
            $events[$key]['start_time'] = date( "h:i A", strtotime( $value['start_time'] ) );
            $events[$key]['end_time'] = date( "h:i A", strtotime( $value['end_time'] ) );
        }

        // echo "<pre>";print_r( $events );die;/

        return view('frontend.events.details')
            ->with( 'event', $events[0] )
            ->with( 'header_categories', $header_categories );
    }

    // Go to featured events calendar page
    public function calendarView()
    {
        $header_categories = $this->getHeaderCategories();

        date_default_timezone_set( Auth::user()->timezone );

        // Get all group session data if exists
        $grp_session = LiveVideo::where([
            [ 'user_id', '!=', Auth::id() ],
            [ 'is_featured_event', 1 ],
            [ 'is_one_to_many', 1 ],
            [ 'session_date', '>=', date( "Y-m-d" ) ]
        ])
            ->orderBy( 'session_date', 'ASC' )
            ->get()->toArray();
        // echo "<pre>";print_r( $grp_session );die;

        $temp = array();

        if( count( $grp_session ) > 0 ) {
            $all_dates = array_unique( array_column( $grp_session, 'session_date' ) );

            $cnt = 0;
            foreach( $all_dates as $key => $value ) {

                // Get count of records for given date
                $get_count = $this->search( $grp_session, 'session_date', $value );

                $temp[$cnt] = array
                (
                    "id" => $cnt,
                    "title" => "+".count( $get_count ),
                    "start" => $value
                );

                $cnt++;
            }
        }

        // echo "<pre>";print_r( $temp );die;

        return view('frontend.events.calendar')
            ->with( 'session_array', $temp )
            ->with( 'header_categories', $header_categories );
    }

    private function getReadMoreText( $string )
    {
        // strip tags to avoid breaking any html
        $string = strip_tags( $string );

        if( strlen( $string ) > 23 ) {
            // truncate string
            $stringCut = substr( $string, 0, 23 );
            $endPoint = strrpos($stringCut, ' ');

            //if the string doesn't contain any space then it will cut without word basis.
            $string = $endPoint? substr( $stringCut, 0, $endPoint ) : substr( $stringCut, 0 );
            $string .= '...';
        }

        return $string;
    }

    // Filter sessions by category
    public function filterSessionsByCategory( Request $request )
    {
        $user_timezone = Auth::user()->timezone;
        $category_id = $request['category_id'];
        $username = $request['username'];

        $data = array();

        $condition = array
        (
            'o.id' => $category_id
        );

        $events = $this->getEventsByCondition($user_timezone, $condition, $username );
        // echo "<pre>";print_r( $events );die;
        if( count( $events ) > 0 ) {
            return response()->json([
                'error' => false,
                'data' => $events
            ]);
            exit;
        } else {
            return response()->json([
                'error' => true,
                'data' => array(),
                'message' => "No events found!"
            ]);
            exit;
        }
    }

    // Filter sessions by username
    public function filterSessionsByUsername( Request $request )
    {

        $user_timezone = Auth::user()->timezone;
        $username = $request['username'];
        $category_ids = $request['category_id'];

        $data = array();

        $condition = array
        (
            'lv.is_featured_event' => 0,
        );

        $events = $this->getEventsByCondition($user_timezone, $condition, $username, $category_ids );
        // echo "<pre>";print_r( $events );die;

        if( count( $events ) > 0 ) {
            return response()->json([
                'error' => false,
                'data' => $events
            ]);
            exit;
        } else {
            return response()->json([
                'error' => true,
                'data' => array(),
                'message' => "No events found!"
            ]);
            exit;
        }
    }

    // Filter sessions by session date
    public function filterSessionsByDate( Request $request )
    {
        $session_date = $request['sel_date'];

        $data = array();

        $condition = array
        (
            'lv.is_featured_event' => 1,
            'lv.is_one_to_many' => 1,
            'lv.session_date' => $session_date
        );

        $events = DB::table( 'live_videos as lv' )
            ->join('users as u', 'u.id', '=', 'lv.user_id')
            ->join('occupations as o', 'o.id', '=', 'u.occupation')
            ->select( 'lv.id as event_id', 'lv.unique_id', 'lv.title', 'lv.session_date', 'lv.start_time', 'lv.end_time', 'lv.total_user_join', 'lv.is_featured_event', 'lv.amount', 'lv.description', 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
            ->where( $condition )
            ->where([
                [ 'u.id', '!=', Auth::id() ]
            ])
            ->orderBy( 'category_name', 'ASC' )
            ->orderBy( 'u.id', 'ASC' )
            ->get();

        if( count( $events ) > 0 ) {

            $events = json_decode( json_encode( $events ), true );

            foreach( $events as $key => $value ) {

                $username = ucwords( $value['name'] );

                if( $value['is_admin_verified'] ) {
                    $username .= ' <img src="'.asset('uploads/verified-user.png').'" class="blue-tick">';
                }

                $data[] = array
                (
                    $username,
                    ucwords( $value['title'] ),
                    date( 'd M Y', strtotime( $value['session_date'] ) ),
                    '$'.number_format( $value['amount'], 2 ),
                    '<a href="'.url( 'groupsession/publisher-sessions' ).'/'.$value['user_unique_id'].'?unique_id='.$value['unique_id'].'" class="btn btn-success">Book</a>'
                );
            }
        }

        // echo "<pre>";print_r( $data );die;

        if( count( $data ) > 0 ) {
            return response()->json([
                'error' => false,
                'data' => $data
            ]);
            exit;
        } else {
            return response()->json([
                'error' => true,
                'data' => array(),
                'message' => "No events found!"
            ]);
            exit;
        }
    }

    // Get events by condition
    private function getEventsByCondition($user_timezone, $condition, $username, $category_ids='' )
    {
        $data = array();
        if( $user_timezone != '' ) {
            date_default_timezone_set( $user_timezone );
        }

        $today = \Carbon\Carbon::now($user_timezone)->format('Y-m-d');
        $video_picture = asset('/images/live_stream.jpg');

        if( $category_ids != '' ) {

            $cat_ids = explode( ",", $category_ids );

            $events = DB::table( 'live_videos as lv' )
                ->join('users as u', 'u.id', '=', 'lv.user_id')
                ->join('occupations as o', 'o.id', '=', 'u.occupation')
                ->select( 'lv.id as event_id', 'lv.unique_id', 'lv.video_url', 'lv.title', 'lv.session_date', 'lv.start_time', 'lv.end_time', 'lv.total_user_join', 'lv.is_featured_event','lv.snapshot', 'lv.amount', 'lv.description','lv.timezone as videoTimezone', 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture','u.timezone as userTimezone', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
                ->where( $condition )
                ->where([
                    [ 'u.id', '!=', Auth::id() ],
                    [ 'lv.session_date', '>=', $today]
                ])
                ->whereRaw("u.name like '%".$username."%' ")
                ->whereIn( "o.id", $cat_ids )
                ->orderBy( 'category_name', 'ASC' )
                ->orderBy( 'u.id', 'ASC' )
                ->get();
        } else {
            $events = DB::table( 'live_videos as lv' )
                ->join('users as u', 'u.id', '=', 'lv.user_id')
                ->join('occupations as o', 'o.id', '=', 'u.occupation')
                ->select( 'lv.id as event_id', 'lv.unique_id', 'lv.video_url', 'lv.title', 'lv.session_date', 'lv.start_time', 'lv.end_time', 'lv.total_user_join', 'lv.is_featured_event', 'lv.amount', 'lv.description','lv.timezone as videoTimezone','lv.snapshot', 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture','u.timezone as userTimezone', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
                ->where( $condition )
                ->where([
                    [ 'u.id', '!=', Auth::id() ],
                    [ 'lv.session_date', '>=', $today ]
                ])
                ->whereRaw("u.name like '%".$username."%' ")
                ->orderBy( 'category_name', 'ASC' )
                ->orderBy( 'u.id', 'ASC' )
                ->get();
        }

        //dd($events);

        $sel_categories = '';

        if( count( $events ) > 0 ) {

            $events = json_decode( json_encode( $events ), true );

            $tmp = array_column( $events, 'category_id' );
            $sel_categories = implode( ',', $tmp );

            foreach( $events as $key => $value ) {

                $start_time = date( "Y-m-d H:i:s", strtotime( $value['session_date']." ".$value['start_time'] ) );
                $end_time = date( "Y-m-d H:i:s", strtotime( $value['session_date']." ".$value['end_time'] ) );


                $new_start_time=Carbon::createFromFormat('Y-m-d H:i:s', $start_time, $value['videoTimezone'])
                    ->setTimezone($user_timezone)->format('Y-m-d H:i:s');
                $new_date=Carbon::createFromFormat('Y-m-d H:i:s', $start_time, $value['videoTimezone'])
                    ->setTimezone($user_timezone)->format('Y-m-d');
                $new_end_time=Carbon::createFromFormat('Y-m-d H:i:s', $end_time, $value['videoTimezone'])
                    ->setTimezone($user_timezone)->format('Y-m-d H:i:s');


                if (  $new_end_time < date("Y-m-d H:i:s") ) {
                    continue;
                }
                if( $value['snapshot'] ) {
                    $video_picture = $value['snapshot'];
                }
                $events[$key]['name'] = ucwords( $value['name'] );
                $events[$key]['title'] = ucwords( $value['title'] );
                //$events[$key]['session_date'] = date( 'd M Y', strtotime( $value['session_date'] ) );
                $events[$key]['session_date'] = $new_date;
                $events[$key]['amount'] = number_format( $value['amount'], 2 );
                $events[$key]['details_url'] = url( 'live-session-detail' ).'/'.Crypt::encrypt($value['unique_id']);
                $events[$key]['url'] = url( 'groupsession/publisher-sessions' ).'/'.$value['user_unique_id'].'?unique_id='.$value['unique_id'];
                $events[$key]['description'] = $this->getReadMoreText( $value['description'] );
                $events[$key]['is_admin_verified'] = $value['is_admin_verified'];
                /*$events[$key]['start_time'] = date( "h:i A", strtotime( $value['start_time'] ) );
                $events[$key]['end_time'] = date( "h:i A", strtotime( $value['end_time'] ) );*/
                $events[$key]['start_time'] = date( "h:i A", strtotime( $new_start_time ) );
                $events[$key]['end_time'] = date( "h:i A", strtotime( $new_end_time ) );
                $events[$key]['encryptVideoId'] = Crypt::encrypt($value['unique_id']);
                $events[$key]['video_image'] = $video_picture;
            }

            // Get all categories
            $categories = array_unique( array_column( $events, 'category_id' ) );

            foreach ($categories as $key => $value) {
                // Get category name
                $category_name = Occupation::find( $value );
                $data[$value]['name'] = strtoupper( $category_name->name );
                $data[$value]['sel_categories'] = $sel_categories;
                $data[$value]['data'] = $this->search( $events, 'category_id', $value );
            }
        }
        return $data;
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
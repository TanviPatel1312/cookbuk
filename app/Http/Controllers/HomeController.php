<?php
namespace App\Http\Controllers;

use App\SessionWishlist;
use App\Timezone;
use App\Traits\EventsTrait;
use App\Traits\LiveSessionTrait;
use App\Traits\SessionTrait;
use App\Traits\UserEventsTrait;
use App\UserRecipe;
use App\UserVideo;
use DateTimeZone;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Helpers\Helper;
use App\User;
use Auth;
use DB;
use Validator;
use View;
use Setting;
use Exception;
use Log;
use App\LiveVideo;
use OpenTok\Session;
use App\Occupation;
use App\State;
use App\City;
use App\Country;
use App\WaitList;
use Carbon\Carbon;
use DateTime;
use App\Traits\CategoriesTrait;
use App\Ethnicities;
use App\UserFollowing;
use App\StoreSessions;
use App\UserPortfolio;
use App\HomeBanner;
use Illuminate\Support\Facades\Crypt;
class HomeController extends Controller {
    protected $UserAPI;
    protected $Paypal;
    use CategoriesTrait;
    use SessionTrait;
    use EventsTrait;
    use LiveSessionTrait;
    use UserEventsTrait;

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

    /**
     * Show the user homepage.
     * @created_by Jaypal Raj
     */
	 
	
    public function index(Request $request)
    {
        $users = array();
        $user_videos = array();
        $liveusers = array();
        $category_users = array();
        $category_videos = array();
        $video_users = array();
        $user_ids = '';

        if (Auth::user()){
            $user_timezone=getIpTimezone();
        }else{
            $user_timezone=getLoginIpTimezone();
        }

        if($user_timezone==''){
            $user_timezone='UTC';
        }
        if( $user_timezone != '' ) {
            date_default_timezone_set( $user_timezone );
        }
        $header_categories = $this->getHeaderCategories();


        // Get all user categories/occupations
        $occupations = Occupation::where([
            [ 'status', 1 ],
            [ 'id', '!=', 0 ]
        ])
            ->get()->toArray();
        //dd($occupations);
        // Get category wise users
        foreach( $occupations as $key => $value ) {
           /* $getCategoryVideos = DB::table('users')
                ->select('*','users.id as users_userid','users.unique_id as users_unique_id','user_videos.id as video_id','user_videos.video_path as video_path')
                ->join('user_videos', 'user_videos.user_id', '=', 'users.id')
                ->where([
                    [ 'users.id', '!=', Auth::id() ],
                    [ 'users.status', 1 ],
                    [ 'users.is_active', 'Yes' ],
                    [ 'user_videos.category_id', $value['id'] ]
                ])
                ->orderby('user_videos.created_at','DECS')
                ->get();
            //dd($getCategoryVideos);
            $user_videos = array();
            $video_users = array();
            //dd($getCategoryVideos);
            if( count($getCategoryVideos) > 0 ) {
                foreach( $getCategoryVideos as $video ) {
                    $user_picture = asset('uploads/placeholder.png');
                    if( $video->picture ) {
                        $user_picture = $video->picture;
                    }
                    $video_users[] = array
                    (
                        'id' => $video->users_userid,
                        'user_unique_id' => $video->unique_id,
                        'name' => strtoupper( $video->name ),
                        'picture' => $user_picture,
                        'occupation' => $video->occupation,
                        'description' => $video->description,
                        'is_admin_verified' => $video->is_admin_verified
                    );

                    // Set default variables
                    $user_videos[] = array
                    (
                        'video_id' => $video->video_id,
                        'video_user_id' => $video->user_id,
                        'video_category' => $video->category_id,
                        'video_title' => $video->title,
                        'video_url' => $video->video_path,
                        'encryptVideoId' => Crypt::encrypt($video->video_id),
                    );
                }
                $category_videos[] = array
                (
                    "users" => $video_users,
                    "category_id" => $value['id'],
                    "encrypted_category_id" => Crypt::encrypt($value['id']),
                    "category" => $value['name'],
                    "data" => $user_videos,
                    "data_cnt" => count( $user_videos )
                );
            }*/
        }

        $getCategoryVideos = DB::table('users')
            ->select('*','users.id as users_userid','users.unique_id as users_unique_id','users.name as users_name','user_videos.id as video_id','user_videos.video_path as video_path')
            ->join('user_videos', 'user_videos.user_id', '=', 'users.id')
            ->where([
                [ 'users.id', '!=', Auth::id() ],
                [ 'users.status', 1 ],
                [ 'users.is_active', 'Yes' ]
            ])
            ->orderby('user_videos.created_at','DECS')
            ->limit(150)
            ->get();
        //dd($getCategoryVideos);
        $user_videos = array();
        $video_users = array();
        //dd($getCategoryVideos);
        if( count($getCategoryVideos) > 0 ) {
            foreach( $getCategoryVideos as $video ) {
                $user_picture = asset('uploads/placeholder.png');
                if( $video->picture ) {
                    $user_picture = $video->picture;
                }
                $video_users[] = array
                (
                    'id' => $video->users_userid,
                    'user_unique_id' => $video->unique_id,
                    'name' => strtoupper( $video->name ),
                    'picture' => $user_picture,
                    'occupation' => $video->occupation,
                    'description' => $video->description,
                    'is_admin_verified' => $video->is_admin_verified,
                    'country_id' => $video->country
                );

                // Set default variables
                $user_videos[] = array
                (
                    'video_id' => $video->video_id,
                    'video_user_id' => $video->user_id,
                    'video_category' => $video->category_id,
                    'video_title' => $video->title,
                    'video_url' => $video->video_path,
                    'encryptVideoId' => Crypt::encrypt($video->video_id),
                    'video_user_name' => $video->users_name
                );
            }
            $category_videos[] = array
            (
                "users" => $video_users,
                "category_id" => !empty($value) ?  $value['id'] : '',
                "encrypted_category_id" => !empty($value) ? Crypt::encrypt($value['id']) : '',
                "category" => !empty($value) ? $value['name'] : '',
                "data" => $user_videos,
                "data_cnt" => count( $user_videos )
            );
            
        }


        //dd($category_videos);
            $today = \Carbon\Carbon::now($user_timezone)->format('Y-m-d');
            $today_time = \Carbon\Carbon::now($user_timezone)->format('Y-m-d H:i:s');

            $getCategoryUsers = DB::table('users')
                ->select('*','users.id as users_userid','users.unique_id as users_unique_id','live_videos.id as videos_id','live_videos.unique_id as videos_unique_id')
                ->join('live_videos', 'live_videos.user_id', '=', 'users.id')
                ->where([
                    [ 'users.id', '!=', Auth::id() ],
                    [ 'users.status', 1 ],
                    [ 'users.is_active', 'Yes' ]
                ])
                ->groupBy('live_videos.user_id')
                ->orderBy('live_videos.session_date', 'ASC')
                ->orderBy( 'live_videos.start_time', 'ASC' )
                ->whereDate('live_videos.session_date','>=', $today)
                /*->whereDate('live_videos.session_date','>=', $today)*/
                /*->groupBy('live_videos.user_id')*/
                ->get();

            //dd($getCategoryUsers);

            $users = array();
            $events = array();

            if( count($getCategoryUsers) > 0 ) {
                foreach( $getCategoryUsers as $user ) {
                    // dd($user);
                    $session_start_time = date( "Y-m-d H:i:s", strtotime( $user->session_date." ".$user->start_time ) );
                    $session_end_time = date( "Y-m-d H:i:s", strtotime( $user->session_date." ".$user->end_time ) );
                    $new_start_time=Carbon::createFromFormat('Y-m-d H:i:s', $session_start_time, $user->timezone)
                        ->setTimezone($user_timezone)->format('H:i A');
                    $new_date=Carbon::createFromFormat('Y-m-d H:i:s', $session_start_time, $user->timezone)
                        ->setTimezone($user_timezone)->format('F d Y');
                    $new_end_time=Carbon::createFromFormat('Y-m-d H:i:s', $session_end_time, $user->timezone)
                        ->setTimezone($user_timezone)->format('Y-m-d H:i:s');

                    if ($new_end_time < date("Y-m-d H:i:s" )) {
                        continue;
                    }
                    //dd('hi');
                    // Set default variables
                    $userOccupation= Crypt::encrypt($user->occupation);
                    $encryptVideoId= Crypt::encrypt($user->videos_unique_id);

                    $user_picture = asset('uploads/placeholder.png');
                    $video_picture = asset('/images/live_stream.jpg');
                    $view_more_url = url( 'events-list' ).'/'.$userOccupation;
                    $islive = 0;
                    $perminute = $user->perminute <= 0 ? '1.00' : number_format( $user->perminute, 2 );

                    if( $user->picture ) {
                        $user_picture = $user->picture;
                    }
                    if( $user->snapshot ) {
                        $video_picture = $user->snapshot;
                    }
                    // Check if user is live
                    $is_live = LiveVideo::where([
                        [ 'is_streaming', DEFAULT_TRUE ],
                        [ 'status', 0 ],
                        [ 'user_id', $user->id ],
                        [ 'is_one_to_many', 0 ]
                    ])
                        ->orderBy( 'id', 'DESC' )
                        ->first();
                    if( $is_live ) {
                        $islive = 1;
                    }
                    $users[] = array
                    (
                        'id' => $user->id,
                        'user_unique_id' => $user->unique_id,
                        'name' => strtoupper( $user->name ),
                        'picture' => $user_picture,
                        'perminute' => $perminute,
                        'islive' => $islive,
                        'url' => $view_more_url,
                        'occupation' => $user->occupation,
                        'description' => $user->description,
                        'is_admin_verified' => $user->is_admin_verified
                    );
                    $events[] = array
                    (
                        'video_id' => $user->videos_id,
                        'video_unique_id' => $user->videos_unique_id,
                        /*'name' => strtoupper( $user->name ),*/
                        'video_picture' => $video_picture,
                        'video_type' => $user->type,
                        'video_title' => $user->title,
                        'video_url' => $user->video_url,
                        'url' => $view_more_url,
                        'video_date' => $new_date,
                        'video_start_time' => $new_start_time,
                        'video_end_time' => $user->end_time,
                        'encryptVideoId' => $encryptVideoId,
                    );
                }
                $category_users[] = array
                (
                    "data" => $users,
                    "event" => $events,
                    "data_cnt" => count( $users )
                );
            }

        $live = LiveVideo::where([
            [ 'user_id', '!=', Auth::id() ],
            [ 'is_streaming', 1 ],
            [ 'status', 0 ],
            [ 'is_one_to_many', 0 ],
            [ 'session_date', date("Y-m-d") ]
        ])->get()->toArray();
        // echo "<pre>";print_r( $live );die;

        if( count( $live ) > 0 ) {

            foreach( $live as $key => $value ) {
                // Session end time
                $session_end_time = $value['session_date']. ' ' .$value['end_time'];

                // Current time
                $current_time = date( "Y-m-d H:i:s" );

                // If session time is not over then get user listing
                if( $current_time < $session_end_time ) {

                    $getUser = User::find( $value['user_id'] );

                    // Set default variables
                    $user_picture = !empty( $getUser->picture ) ? $getUser->picture : asset('uploads/placeholder.png');
                    $view_more_url = route( 'user.payment_url', array( 'id' => $value['id'], 'user_id' => $value['user_id'] ) );
                    $islive = 1;
                    $perminute = $getUser->perminute <= 0 ? '1.00' : number_format( $getUser->perminute, 2 );

                    $liveusers[] = array
                    (
                        'id' => $value['user_id'],
                        'name' => strtoupper( $getUser->name ),
                        'picture' => $user_picture,
                        'perminute' => $perminute,
                        'islive' => $islive,
                        'url' => $view_more_url,
                        'occupation' => $getUser->occupation,
                        'description' => $getUser->description,
                        'is_admin_verified' => $getUser->is_admin_verified
                    );

                } else {

                    $model = LiveVideo::where( "id", $value['id'] )->update([
                        'status' => DEFAULT_TRUE,
                        'is_streaming' => 0
                    ]);

                }
            }
        }

        // echo "<pre>";print_r( $liveusers );die;
        $liveusers_cnt = count( $liveusers );

        // get user_ids in  string to pass to filter page
        if( $liveusers_cnt > 5 ) {
            $user_ids = implode( ",", array_column( $liveusers , 'id' ) );
        }

        $banners= HomeBanner::where ('status', 1 )->get()->toArray();
        $recipes= UserRecipe::where ('user_id','!=', Auth::id())->get()->toArray();
        $countries = Country::where('flag', '!=', null)->where('status',1)->orderBy( 'name', 'ASC' )->get()->toArray();
        //dd($category_videos);
        return view('frontend.index')
            ->with( 'all_users', array_slice( $liveusers, 0, 5 ) )
            ->with( 'liveusers_cnt', $liveusers_cnt )
            ->with( 'user_ids', $user_ids )
            ->with( 'user_occupations', $occupations )
            ->with( 'countries', $countries )
            ->with( 'category_users', $category_users )
            ->with( 'header_categories', $header_categories )
            ->with( 'banners', $banners)
            ->with( 'category_videos', $category_videos)
            ->with( 'recipes', $recipes);
    }

    /*public function userCard( $user_unique_id )
    {
      $header_categories = $this->getHeaderCategories();

      $streamer = User::select('id','unique_id','name','email','picture','dob','timezone','occupation','perminute','country','state','city','description','is_admin_verified')->where( 'unique_id', $user_unique_id )
      ->get()
      ->map( function( $item ) {

        // Get user category
        $item->occupation_name = '';
        $category = Occupation::select('name')->where( 'id', $item->occupation )->first();
        if( !empty( $category ) ) {
          $item->occupation_name = $category->name;
        }

        // Get user country
        $item->country_name = '';
        $country = Country::select('name')->where( 'id', $item->country )->first();
        if( !empty( $country ) ) {
          $item->country_name = $country->name;
        }

        // Get user state
        $item->state_name = '';
        $state = State::select('name')->where( 'id', $item->state )->first();
        if( !empty( $state ) ) {
          $item->state_name = $state->name;
        }

        // Get user ethnicity
        $item->ethinicity_name = '';
        $ethinicity = Ethnicities::select('ethnicity')->where( 'id', $item->city )->first();
        if( !empty( $ethinicity ) ) {
          $item->ethinicity_name = $ethinicity->ethnicity;
        }

        // Get count of followers
        $item->followers = UserFollowing::where( 'following_user_id', $item->id )->get()->count();

        // Check if auth user have followed this user
        $item->is_following = UserFollowing::where([
          [ 'user_id', Auth::id() ],
          [ 'following_user_id', $item->id ]
        ])->first();

        return $item;
      })
      ->toArray();

      return view('frontend.user.user_card')
      ->with( 'streamer', $streamer[0] )
      ->with( 'header_categories', $header_categories );
    }*/

    public function userCard( $user_unique_id )
    {
        $header_categories = $this->getHeaderCategories();

        $streamer = User::where( 'unique_id', $user_unique_id )
            ->get()
            ->map( function( $item ) {

                // Get user category
                $item->occupation_name = '';
                $category = Occupation::select('name')->where( 'id', $item->occupation )->first();
                if( !empty( $category ) ) {
                    $item->occupation_name = $category->name;
                }

                // Get user country
                $item->country_name = '';
                $country = Country::select('name')->where( 'id', $item->country )->first();
                if( !empty( $country ) ) {
                    $item->country_name = $country->name;
                }

                // Get user state
                $item->state_name = '';
                $state = State::select('name')->where( 'id', $item->state )->first();
                if( !empty( $state ) ) {
                    $item->state_name = $state->name;
                }

                // Get user ethnicity
                $item->ethinicity_name = '';
                $ethinicity = Ethnicities::select('ethnicity')->where( 'id', $item->city )->first();
                if( !empty( $ethinicity ) ) {
                    $item->ethinicity_name = $ethinicity->ethnicity;
                }

                // Get count of followers
                $item->followers = UserFollowing::where( 'following_user_id', $item->id )->get()->count();

                // Check if auth user have followed this user
                $item->is_following = UserFollowing::where([
                    [ 'user_id', Auth::id() ],
                    [ 'following_user_id', $item->id ]
                ])->first();

                // Get user portfolio if any
                $item->portfolio_cnt = 0;
                $item->portfolio = array();

                $portfolio = UserPortfolio::where( 'user_id', $item->id )->get()->toArray();
                if( !empty( $portfolio ) ) {
                    $item->portfolio = $portfolio;
                    $item->portfolio_cnt = count( $portfolio );
                }

                // Get area of expertise
                $item->area_of_expertise = $item->area_of_expertise != '' ? explode( ",", $item->area_of_expertise ) : array();

                return $item;
            })
            ->toArray();

        $selected_sess = array();

        // Subscriber's timezone
        $user_timezone = Auth::user()->timezone;

        // Get user's group session
        date_default_timezone_set( $user_timezone );

        // Get all group session data if exists
        $grp_session = LiveVideo::where([
            [ 'user_id', $streamer[0]['id'] ],
            [ 'is_one_to_many', 1 ],
            [ 'is_invite_only', 0 ],
            [ 'session_date', '>=', date( "Y-m-d" ) ]
        ])
            ->orderBy( 'session_date', 'ASC' )
            ->get()
            ->map( function( $item ) {

                $item->session_start_time = date( "Y-m-d H:i:s", strtotime( $item->session_date." ".$item->start_time ) );
                $item->session_end_time = date( "Y-m-d H:i:s", strtotime( $item->session_date." ".$item->end_time ) );

                return $item;
            })
            ->toArray();
        // echo "<pre>";print_r( $grp_session );die;

        foreach( $grp_session as $key => $value ) {

            if( $value['session_end_time'] < date( "Y-m-d H:i:s" ) ) {
                continue;
            }

            $selected_sess[] = $value;
        }

        $temp = array();

        if( count( $selected_sess ) > 0 ) {
            $all_dates = array_unique( array_column( $selected_sess, 'session_date' ) );

            $cnt = 0;
            foreach( $all_dates as $key => $value ) {

                // Get count of records for given date
                $get_count = $this->search( $selected_sess, 'session_date', $value );

                $temp[$cnt] = array
                (
                    "id" => $cnt,
                    "title" => "+".count( $get_count ),
                    "start" => $value
                );

                $cnt++;
            }
        }

        $user_video = UserVideo::where( "user_id", $streamer[0]['id'] )->orderby('created_at','DECS')->get()->toArray();
        $user_recipes = UserRecipe::where( "user_id", $streamer[0]['id'] )->orderby('created_at','DECS')->get()->toArray();

        // return view('frontend.user.user_card')
        return view('frontend.user.user_card_temp')
            ->with( 'streamer', $streamer[0] )
            ->with( 'session_array', $temp )
            ->with('user_video', $user_video)
            ->with('user_recipes', $user_recipes)
            ->with( 'header_categories', $header_categories );
    }

    /***
     * Take to user details page on click of user box on homepage
     ***/
    public function payment_url( Request $request )
    {
        // Get header categories
        $header_categories = $this->getHeaderCategories();

        $id = $request->id;
        $user_id = $request->user_id;

        if( !Auth::check() || !$user_id ) {
            return redirect(route('user.login.form'));
        } else {

            $video = LiveVideo::where([
                [ "id", $id ],
                [ "is_one_to_many", 0 ]
            ])->get()->toArray();

            if( count( $video ) > 0 ) {
                $video = $video[0];

                // check if user is not subscriber it self
                if( Auth::id() == $video['user_id'] ) {
                    \Session::flash('err_message', 'Unauthorized Access!');
                    return redirect( route( 'user.dashboard' ) );
                }

                // Check if user is already live
                $isSubscriberLive = WaitList::where([
                    [ "live_video_id", $video['id'] ],
                    [ "live_video_viewer_id", Auth::id() ],
                    [ "is_one_to_many" , 0 ],
                ])->first();

                // If not live or joined before then take to booking page
                if( empty( $isSubscriberLive ) ) {

                    $streamer = User::find( $video['user_id'] );

                    // Get count of followers
                    $followers_cnt = UserFollowing::where( 'following_user_id', $streamer->id )->get()->count();

                    // Check if auth user have followed this user
                    $is_following = UserFollowing::where([
                        [ 'user_id', Auth::id() ],
                        [ 'following_user_id', $streamer->id ]
                    ])->first();

                    return view('frontend.user.live-videos.invoice')
                        ->with( 'page', 'live-video-invoice' )
                        ->with( 'video', $video )
                        ->with( 'streamer', $streamer)
                        ->with( 'followers_cnt', $followers_cnt)
                        ->with( 'is_following', $is_following)
                        ->with( 'subPage', 'live-video-invoice' )
                        ->with( 'header_categories', $header_categories );
                } else {
                    $startTime = $isSubscriberLive->start_time;
                    $liveMinutes = $isSubscriberLive->will_video_minute;
                    $endTime = date( "Y-m-d H:i:s", strtotime( '+'.$liveMinutes.' minutes', strtotime( $startTime ) ) );
                    $current_time = date( "Y-m-d H:i:s" );

                    // Check if session time is over
                    // Set flags in database accordingly
                    if( $current_time >= $endTime  ) {
                        $isSubscriberLive->is_compleat = 1;
                        $isSubscriberLive->ad_complete = 1;
                        $isSubscriberLive->connectionId = NULL;
                        $isSubscriberLive->video_status = 0;
                        $isSubscriberLive->save();

                        \Session::flash('err_message', 'Your purchased minutes have been used!');
                        return redirect( route( 'user.session.over' ) );
                    } else {

                        // Check if user is live ( que_status = 0 )
                        if( $isSubscriberLive->que_status == 0  ) {

                            // Check if ad is watched or not
                            if( $isSubscriberLive->ad_complete == 1 ) {

                                // waiting id store in session for security
                                session( ['waiting_list_id' => $isSubscriberLive->id] );

                                return redirect( route( 'user.live_video.start_broadcasting_new_subscriber', array(
                                    'id' => $video['unique_id'],
                                    'c_id' => 0,
                                    'w_id' => $isSubscriberLive->id,
                                    'subscriber_minutes' => $isSubscriberLive->will_video_minute
                                ) ) );

                            } else {
                                $curtime = date( 'm/d/Y H:i:s', strtotime( '+1 minutes +30 seconds' ) );

                                return redirect( route( 'user.redirectToAd', array(
                                    'id' => $video['unique_id'],
                                    'c_id' => 0,
                                    'w_id' => $isSubscriberLive->id,
                                    'subscriber_minutes' => $isSubscriberLive->will_video_minute,
                                    'ad_complete_time' => $this->convertDateToUserTimezone( $curtime, Auth::user()->timezone ),
                                    'publisher_id' => $video['user_id']
                                ) ) );
                            }

                        } else {
                            // Remove 1 minute 30 seconds from start time of current user so ad can start early before live user's timer runs out
                            $current_user_start_time_upd = date( "Y-m-d H:i:s", strtotime( '-1 minutes -30 seconds', strtotime( $isSubscriberLive->start_time ) ) );

                            $cnt_data = array
                            (
                                'start_time' => $current_user_start_time_upd,
                                'id' => $video['unique_id'],
                                'c_id' => $video['channel_id'],
                                'w_id' => $isSubscriberLive->id,
                                'publisher_id' => $video['user_id'],
                                'subscriber_minutes' => $isSubscriberLive->will_video_minute
                            );

                            return redirect( route( 'user.live_video.wait', $cnt_data ) );
                        }
                    }
                }
            } else {
                \Session::flash('err_message', 'Session not found!');
                return redirect( route( 'user.dashboard' ) );
            }
        }
    }

    // Check if user is live in one to one session at current time
    public function userLiveOneToOne()
    {
        if( Auth::check() ) {
            $user = Auth::user();
            // echo "<pre>";print_r( $user->toArray() );die;

            // Check if user having any session for current date
            $is_live_session = LiveVideo::select( '*', DB::raw('CONCAT(session_date, " ", end_time ) AS session_end_time') )
                ->where([
                    [ "user_id", $user->id ],
                    [ "session_date", date("Y-m-d") ],
                    [ 'is_one_to_many', 0 ]
                ])
                ->orderBy( "id", "DESC" )
                ->first();

            if( !empty( $is_live_session ) ) {

                $cur_date_time = date( "Y-m-d H:i:s" );

                if( $cur_date_time < $is_live_session->session_end_time ) {

                    // Get session id
                    $sessionData = StoreSessions::where([
                        [ 'live_video_id', $is_live_session->id ],
                        [ 'is_one_to_many', 0 ]
                    ])->first();

                    $livedata['id'] = $is_live_session->unique_id;
                    $livedata['c_id'] = $is_live_session->channel_id;
                    $livedata['token'] = $is_live_session->token;
                    $livedata['session_id'] = $sessionData->session;

                    $liveURL = route( 'user.live_video.start_broadcasting_new', $livedata );

                    return response()->json([
                        'error' => false,
                        'liveURL' => $liveURL
                    ]);
                    exit;
                }

            } else {
                return response()->json([
                    'error' => true
                ]);
                exit;
            }

        } else {
            return response()->json([
                'error' => true
            ]);
            exit;
        }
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

    // Convert date to user's timezon
    private function convertDateToUserTimezone( $user_date, $user_timezone )
    {
        // Set time
        $time = new DateTime( $user_date );

        // echo $time->format( 'Y-m-d H:i:s' );echo "<br>";

        // Get Timezone - Los Angeles
        $userTimezone = new \DateTimeZone( $user_timezone );

        $time->setTimeZone( $userTimezone );

        // Convert UTC to Los Angeles
        return $time->format( 'm/d/Y H:i:s' );
    }

    public function eventList( Request $request, $occupation_id )
    {
        $occupation_id = Crypt::decrypt($occupation_id);

        $user_timezone=getIpTimezone();
        //dd($user_timezone);

        $timezones = Timezone::orderBy( 'id', 'ASC' )->get()->toArray();
        try {
            $header_categories = $this->getHeaderCategories();

            // Get all Cook session data if exists
            $session_list = $this->getEventsList( $occupation_id, $user_timezone );

            return view( 'frontend.event_list' )
                ->with( 'session_list', $session_list )
                ->with( 'user_timezone', $user_timezone )
                ->with( 'timezones', $timezones )
                ->with('category',$occupation_id)
                ->with( 'header_categories', $header_categories );

        } catch( \Exception $e ) {

            DB::rollBack();

            $timestamp = Carbon::now()->timestamp;
            \Log::emergency("Error Code: ".$timestamp. " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

            return response()->json([
                'error'   => true,
                'message' => 'Something went wrong, Error Code:'.$timestamp,
            ]);
        }
    }

    public function userEventList( Request $request, $user_id )
    {
        $user_id = Crypt::decrypt($user_id);

        $user_timezone=getIpTimezone();
        //dd($user_timezone);

        $timezones = Timezone::orderBy( 'id', 'ASC' )->get()->toArray();
        try {
            $header_categories = $this->getHeaderCategories();

            // Get all Cook session data if exists
            $session_list = $this->getUserEventsList( $user_id, $user_timezone );

            $user_name=getUserName($user_id);
            return view( 'frontend.user_event_list' )
                ->with( 'session_list', $session_list )
                ->with( 'user_timezone', $user_timezone )
                ->with( 'timezones', $timezones )
                ->with('user_name',$user_name)
                ->with( 'header_categories', $header_categories );

        } catch( \Exception $e ) {

            DB::rollBack();

            $timestamp = Carbon::now()->timestamp;
            \Log::emergency("Error Code: ".$timestamp. " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

            return response()->json([
                'error'   => true,
                'message' => 'Something went wrong, Error Code:'.$timestamp,
            ]);
        }
    }

    public function liveSessionDetail( Request $request, $unique_id )
    {
        $video_unique_id = Crypt::decrypt($unique_id);

        $user_timezone=getIpTimezone();
        //dd($user_timezone);

        $timezones = Timezone::orderBy( 'id', 'ASC' )->get()->toArray();
        try {
            $header_categories = $this->getHeaderCategories();

            // Get all Cook session data if exists
            $session_list = $this->getLiveSession( $video_unique_id, $user_timezone );

            //dd($session_list);

            return view( 'frontend.live_session_detail' )
                ->with( 'session_list', $session_list )
                ->with( 'user_timezone', $user_timezone )
                ->with( 'timezones', $timezones )
                ->with( 'header_categories', $header_categories );

        } catch( \Exception $e ) {

            DB::rollBack();

            $timestamp = Carbon::now()->timestamp;
            \Log::emergency("Error Code: ".$timestamp. " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

            return response()->json([
                'error'   => true,
                'message' => 'Something went wrong, Error Code:'.$timestamp,
            ]);
        }
    }

    public function allLiveSessions(Request $request){

    }

    public function recipeDetail( Request $request, $recipe_id )
    {
        $rid = Crypt::decrypt($recipe_id);

        try {

            $recipe = UserRecipe::where('id',$rid)->get()->toArray();

            return view('frontend.recipe_detail')
                ->with('recipe', $recipe)->with('encrypt_id',$recipe_id);

        } catch( \Exception $e ) {

            DB::rollBack();

            $timestamp = Carbon::now()->timestamp;
            \Log::emergency("Error Code: ".$timestamp. " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

            return response()->json([
                'error'   => true,
                'message' => 'Something went wrong, Error Code:'.$timestamp,
            ]);
        }
    }

}
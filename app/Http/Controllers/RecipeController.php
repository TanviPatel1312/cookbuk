<?php

namespace App\Http\Controllers;
use App\UserRecipe;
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
use App\Cuisine;
use App\Diet;
use App\Dish;
use App\Meal;
use App\WaitList;
use Carbon\Carbon;
use DateTime;
use App\Traits\CategoriesTrait;
use App\SessionWishlist;
use PhpParser\Node\Stmt\Foreach_;

class RecipeController extends Controller {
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


        $condition = array
        ('lv.status' => 1);
        $events = $this->getEventsByCondition1('',$condition, '', '' );

        $sel_categories = '';

        // if( count( $events ) > 0 ) {
        //     $get_sel_categories = array_column( $events, 'sel_categories' );
        //     $sel_categories = $get_sel_categories[0];
        // }

        //$recipes= UserRecipe::where ('user_id','!=', Auth::id())->get()->toArray();
        // Get all categories for filter
        $all_categories = Occupation::select( 'id', 'name' )->where( 'status', 1 )->get()->toArray();
        $all_cuisine = Cuisine::select('id','cuisine_name')->get()->toarray();
        $all_diet = Diet::select('id','diet_name')->get()->toarray();
        $all_dish = Dish::select('id','dish_name')->get()->toarray();
        $all_meal = Meal::select('id','meal_name')->get()->toarray();
        //dd($events);

        return view('frontend.recipe.recipes')
            ->with( 'events', $events )
            ->with( 'all_categories', $all_categories )
            ->with( 'sel_categories', $sel_categories )
            ->with( 'all_cuisine', $all_cuisine )
            ->with( 'all_diet', $all_diet )
            ->with( 'all_dish', $all_dish )
            ->with( 'all_meal', $all_meal );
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

    // Filter recipes by category
    public function filterRecipeByCategory( Request $request )
    {
        // $category_id = $request['category_id'];
        $username = $request['username'];
        $diet_id = $request['diet_id'];
        $dish_id = $request['dish_id'];
        $cuisine_id = $request['cuisine_id'];
        $meal_id = $request['meal_id'];

        $data = array();

        $condition = array
        (
            // 'category_id' => $category_id,
            'cuisine_id' => $cuisine_id,
            'diet_id' => $diet_id,
            'dish_id' => $dish_id,
            'meal_id'  => $meal_id,
            'username'  => $username
        );

        $events = $this->getEventsByCondition1('', $condition, $username );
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
                'message' => "No recipe found!"
            ]);
            exit;
        }
    }

    // Filter sessions by username
    public function filterRecipeByUsername( Request $request )
    {
        $username = $request['username'];
        $category_ids = $request['category_id'];
        $meal_id = $request['meal_id'];
        $cuisine_id = $request['cuisine_id'];
        $diet_id = $request['diet_id'];
        $dish_id = $request['dish_id'];
        $data = array();

        $condition = array('lv.status' => 1);

        $events = $this->getEventsByCondition1('', $condition, $username, $category_ids,$meal_id,$cuisine_id,$diet_id,$dish_id);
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
                'message' => "No recipe found!"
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
        $video_picture = asset('/images/live_stream.jpg');

        if( $category_ids != '' ) {
            $cat_ids = explode( ",", $category_ids );

            $events = DB::table( 'user_recipes as lv' )
                ->join('users as u', 'u.id', '=', 'lv.user_id')
                ->join('occupations as o', 'o.id', '=', 'lv.category_id')
                ->select( 'lv.id as recipe_id', 'lv.feature_image', 'lv.title', 'lv.category_id as recipe_category','lv.prep_time', 'lv.cook_time', 'lv.cool_time','lv.total_time','lv.course','lv.servings','lv.calories','lv.equipment','lv.ingredients','lv.instructions','lv.nutrition', 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture','u.timezone as userTimezone', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
                ->where( $condition )
                ->where([
                    [ 'u.id', '!=', Auth::id() ]
                ])
                ->whereRaw("u.name like '%".$username."%' ")
                ->whereIn( "o.id", $cat_ids )
                ->orderBy( 'category_name', 'ASC' )
                ->orderBy( 'u.id', 'ASC' )
                ->get();
        } else {
            $events = DB::table( 'user_recipes as lv' )
                ->join('users as u', 'u.id', '=', 'lv.user_id')
                ->join('occupations as o', 'o.id', '=', 'lv.category_id')
                ->select( 'lv.id as recipe_id', 'lv.feature_image', 'lv.title', 'lv.category_id as recipe_category','lv.prep_time', 'lv.cook_time', 'lv.cool_time','lv.total_time','lv.course','lv.servings','lv.calories','lv.equipment','lv.ingredients','lv.instructions','lv.nutrition', 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture','u.timezone as userTimezone', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
                ->where( $condition )
                ->where([
                    [ 'u.id', '!=', Auth::id() ]
                ])
                ->whereRaw("u.name like '%".$username."%' ")
                ->orderBy( 'category_name', 'ASC' )
                ->orderBy( 'u.id', 'ASC' )
                ->get();
        }

        $sel_categories = '';

        if( count( $events ) > 0 ) {

            $events = json_decode( json_encode( $events ), true );

            $tmp = array_column( $events, 'category_id' );
            $sel_categories = implode( ',', $tmp );

            foreach( $events as $key => $value ) {
                if( $value['feature_image'] ) {
                    $video_picture = $value['feature_image'];
                }else{
                    $video_picture = asset('/images/live_stream.jpg');
                }
                $events[$key]['title'] = ucwords( $value['title'] );
                $events[$key]['details_url'] = url( 'recipe-detail' ).'/'.Crypt::encrypt($value['recipe_id']);
                $events[$key]['feature_image'] = $video_picture;
                $events[$key]['recipe_category'] = $value['recipe_category'];
                $events[$key]['prep_time'] = $value['prep_time'];
                $events[$key]['cook_time'] = $value['cook_time'];
                $events[$key]['cool_time'] = $value['cool_time'];
                $events[$key]['total_time'] = $value['total_time'];
                $events[$key]['course'] = $value['course'];
                $events[$key]['servings'] = $value['servings'];
                $events[$key]['calories'] = $value['calories'];
                $events[$key]['equipment'] = $value['equipment'];
                $events[$key]['ingredients'] = $value['ingredients'];
                $events[$key]['instructions'] = $value['instructions'];
                $events[$key]['nutrition'] = $value['nutrition'];
                $events[$key]['host_id'] = $value['host_id'];
                $events[$key]['name'] = $value['name'];
                $events[$key]['picture'] = $value['picture'];
                $events[$key]['category_id'] = $value['category_id'];
                $events[$key]['category_name'] = $value['category_name'];
                $events[$key]['encryptRecipeId'] = Crypt::encrypt($value['recipe_id']);
            }
            //dd($events);
            // Get all categories
            $categories = array_unique( array_column( $events, 'category_id' ) );
            foreach ($categories as $key => $val) {
                // Get category name
                $category_name = Occupation::find( $val );
                $data[$val]['name'] = strtoupper( $category_name->name );
                $data[$val]['sel_categories'] = $sel_categories;
                $data[$val]['data'] = $this->search( $events, 'category_id', $val );
            }
        }
        //dd($data);
        return $data;
    }
    private function getEventsByCondition1($user_timezone, $condition, $username, $category_ids='' ,$meal_id ='',$cuisine_id='',$diet_id='',$dish_id='')
    {
        $data = array();
        $video_picture = asset('/images/live_stream.jpg');
        $events = UserRecipe::join('recipe_by_meal', 'recipe_by_meal.user_recipe_id', '=', 'user_recipes.id','left')
        ->join('recipe_by_diet','recipe_by_diet.user_recipe_id', '=', 'user_recipes.id', 'left')
        ->join('recipe_by_cuisine','recipe_by_cuisine.user_recipe_id', '=', 'user_recipes.id', 'left')
        ->join('users', 'users.id', '=', 'user_recipes.user_id', 'left')
        ->join('dish', 'dish.id', '=', 'user_recipes.dish')
        ->select('recipe_by_meal.*','recipe_by_diet.*','recipe_by_cuisine.*','user_recipes.dish', 'user_recipes.id as recipe_id', 'user_recipes.feature_image', 'user_recipes.title','user_recipes.prep_time', 'user_recipes.cook_time', 'user_recipes.cool_time','user_recipes.total_time','user_recipes.course','user_recipes.servings','user_recipes.calories','user_recipes.equipment','user_recipes.ingredients','user_recipes.instructions','user_recipes.nutrition', 'users.id as host_id', 'users.unique_id as user_unique_id', 'users.name', 'users.email', 'users.picture','users.timezone as userTimezone', 'users.is_admin_verified');

        if(!empty($condition['meal_id'])) {
        $events = $events->where('meal_id', !empty($condition['meal_id'])? $condition['meal_id'] : '');
        }
        if(!empty($condition['diet_id'])) {
        $events = $events->where('diet_id', !empty($condition['diet_id'])? $condition['diet_id'] : '');
        }
        if(!empty($condition['cuisine_id'])) {
        $events = $events->where('cuisine_id', !empty($condition['cuisine_id']) ? $condition['cuisine_id'] : '');
        }
        if(!empty($condition['dish_id'])) {
        $events = $events->where('dish', !empty($condition['dish_id']) ? $condition['dish_id'] : '');
        }

        $events = $events->where('user_id', '!=', Auth::id())
        ->whereRaw("users.name like '%".$username."%' ")->groupBy('user_recipes.id')
        ->get();

        // if( $category_ids != '' ) {
        //     $cat_ids = explode( ",", $category_ids );

        //     $events = DB::table( 'user_recipes as lv' )
        //         ->join('users as u', 'u.id', '=', 'lv.user_id')
        //         ->join('occupations as o', 'o.id', '=', 'lv.category_id')
        //         ->select( 'lv.id as recipe_id', 'lv.feature_image', 'lv.title', 'lv.category_id as recipe_category','lv.prep_time', 'lv.cook_time', 'lv.cool_time','lv.total_time','lv.course','lv.servings','lv.calories','lv.equipment','lv.ingredients','lv.instructions','lv.nutrition', 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture','u.timezone as userTimezone', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
        //         // ->where( $condition )
        //         ->where([
        //             [ 'u.id', '!=', Auth::id() ]
        //         ])
        //         ->whereRaw("u.name like '%".$username."%' ")
        //         ->whereIn( "o.id", $cat_ids )
        //         ->orderBy( 'category_name', 'ASC' )
        //         ->orderBy( 'u.id', 'ASC' )
        //         ->get();
        // } else {
        //     $events = DB::table( 'user_recipes as lv' )
        //         ->join('users as u', 'u.id', '=', 'lv.user_id')
        //         ->join('occupations as o', 'o.id', '=', 'lv.category_id')
        //         ->select( 'lv.id as recipe_id', 'lv.feature_image', 'lv.title', 'lv.category_id as recipe_category','lv.prep_time', 'lv.cook_time', 'lv.cool_time','lv.total_time','lv.course','lv.servings','lv.calories','lv.equipment','lv.ingredients','lv.instructions','lv.nutrition', 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture','u.timezone as userTimezone', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
        //         // ->where( $condition )
        //         ->where([
        //             [ 'u.id', '!=', Auth::id() ]
        //         ])
        //         ->whereRaw("u.name like '%".$username."%' ")
        //         ->orderBy( 'category_name', 'ASC' )
        //         ->orderBy( 'u.id', 'ASC' )
        //         ->get();
        // }

        // $sel_categories = '';

        if( count( $events ) > 0 ) {

            $events = json_decode( json_encode( $events ), true );

            // $tmp = array_column( $events, 'category_id' );
            // $sel_categories = implode( ',', $tmp );

            foreach( $events as $key => $value ) {
                if( $value['feature_image'] ) {
                    $video_picture = $value['feature_image'];
                }else{
                    $video_picture = asset('/images/live_stream.jpg');
                }
                $events[$key]['title'] = ucwords( $value['title'] );
                $events[$key]['details_url'] = url( 'recipe-detail' ).'/'.Crypt::encrypt($value['recipe_id']);
                $events[$key]['feature_image'] = $video_picture;
                // $events[$key]['recipe_category'] = $value['recipe_category'];
                $events[$key]['prep_time'] = $value['prep_time'];
                $events[$key]['cook_time'] = $value['cook_time'];
                $events[$key]['cool_time'] = $value['cool_time'];
                $events[$key]['total_time'] = $value['total_time'];
                $events[$key]['course'] = $value['course'];
                $events[$key]['servings'] = $value['servings'];
                $events[$key]['calories'] = $value['calories'];
                $events[$key]['equipment'] = $value['equipment'];
                $events[$key]['ingredients'] = $value['ingredients'];
                $events[$key]['instructions'] = $value['instructions'];
                $events[$key]['nutrition'] = $value['nutrition'];
                $events[$key]['host_id'] = $value['host_id'];
                $events[$key]['name'] = $value['name'];
                $events[$key]['picture'] = $value['picture'];
                // $events[$key]['category_id'] = $value['category_id'];
                // $events[$key]['category_name'] = $value['category_name'];
                $events[$key]['encryptRecipeId'] = Crypt::encrypt($value['recipe_id']);
            }
            // Get all categories
            // $categories = array_unique( array_column( $events, 'category_id' ) );
            // foreach ($categories as $key => $val) {
            //     // Get category name
            //     $category_name = Occupation::find( $val );
            //     $data[$val]['name'] = strtoupper( $category_name->name );
            //     // $data[$val]['sel_categories'] = $sel_categories;
            //     $data[$val]['data'] = $this->search( $events, 'category_id', $val );
            // }
        }
        // dd($events);
        return $events;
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
<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Helpers\Helper;
use App\Settings;
use App\User;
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
use App\Category;
use App\StoreSessions;
use App\Occupation;
use App\LiveVideo;
use Carbon\Carbon;
use DateTime;
use App\Traits\CategoriesTrait;
use App\Traits\SessionTrait;

class CategoryVideoController extends Controller {
    protected $UserAPI;
    protected $Paypal;
    use CategoriesTrait;
    use SessionTrait;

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

    public function index( $category_id, Request $request )
    {
        if( !Auth::check() ) {
            return redirect( route('user.login.form') );
        }
        $header_categories = $this->getHeaderCategories();
        $category_id = Crypt::decrypt($category_id);

        $allvideos = DB::table('users')
            ->select('*','users.id as users_userid','users.unique_id as users_unique_id','user_videos.id as video_id','user_videos.video_path as video_path')
            ->join('user_videos', 'user_videos.user_id', '=', 'users.id')
            ->where([
                [ 'users.id', '!=', Auth::id() ],
                [ 'users.status', 1 ],
                [ 'users.is_active', 'Yes' ],
                [ 'user_videos.category_id', $category_id ]
            ])->orderby('user_videos.created_at','DECS')
            ->get();
        $videos = array();

        foreach( $allvideos as  $video ) {
            $videos[] = array
            (
                'video_id' => $video->video_id,
                'video_user_id' => $video->user_id,
                'video_category' => $video->category_id,
                'video_title' => $video->title,
                'video_url' => $video->video_path,
                'encryptVideoId' => Crypt::encrypt($video->video_id),
            );
        }

        // get category name
        $categoryData = Occupation::find($category_id);
        return view('frontend.user.video.index')
            ->with( 'all_videos', $videos )
            ->with( 'categoryData', $categoryData )
            ->with( 'header_categories', $header_categories );
    }

}
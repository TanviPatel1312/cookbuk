<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Jobs\sendPushNotification;
use App\Requests;
use App\Admin;
use App\Moderator;
use App\VideoTape;
use App\AdminVideoImage;
use App\User;
use App\Subscription;
use App\UserPayment;
use App\UserHistory;
use App\Helpers\AppJwt;
use App\Wishlist;
use App\Flag;
use App\LiveVideo;
use App\UserRating;
use App\Settings;
use App\Coupon;
use App\Page;
use App\Helpers\Helper;
use App\Helpers\EnvEditorHelper;
use Validator;
use App\BannerAd;
use Auth;
use Setting;
use Log;
use DB;
use Exception;
use App\Jobs\CompressVideo;
use App\VideoAd;
use App\AssignVideoAd;
use App\VideoTapeImage;
use App\AdsDetail;
use App\Channel;
use App\Redeem;
use App\RedeemRequest;
use App\PayPerView;
use App\Repositories\CommonRepository as CommonRepo;
use App\Repositories\AdminRepository as AdminRepo;
use App\Repositories\VideoTapeRepository as VideoRepo;
use App\Jobs\NormalPushNotification;
use App\ChannelSubscription;
use App\Category;
use App\Points;
use App\Tag;
use App\VideoTapeTag;
use App\CustomLiveVideo;
use App\LiveVideoPayment;
use App\UserSubscription;
use App\UserSubscriptionPayment;
use App\Traits\DatatablTrait;
use File;
use App\Occupation;
use App\State;
use App\City;
use App\Country;
use Intervention\Image\ImageManagerStatic as Image;

class AdminController extends Controller {
  use DatatablTrait;

  public function __construct()
  {
    $this->middleware('admin');
  }

  public function settings()
  {
    $settings = array();
    $result = EnvEditorHelper::getEnvValues();
    return view('admin.settings.settings')
    ->with('settings' , $settings)
    ->with('result', $result)
    ->withPage('settings')
    ->with('sub_page','');     
  }

  // Save site setting admin
  public function site_settings(Request $request)
  {
    // echo "<pre>";print_r( $request->all() );die;
    $settings = Settings::all();
    $check_streaming_url = "";

    if( $settings ) {
      foreach( $settings as $setting ) {
        $key = $setting->key;

        if( $setting->key == 'site_name') {

          if( $request->has('site_name') ) {

            $setting->value = $request->site_name;

            $site_name = preg_replace('/[^A-Za-z0-9\-]/', '', $request->site_name);

            \Enveditor::set('SITENAME',$site_name);

          }

        } else if( $setting->key == 'site_icon' ) {

          if( $request->hasFile('site_icon') ) {

            if( $setting->value ) {
              Helper::delete_picture($setting->value, "/uploads/images/");
            }

            $setting->value = Helper::normal_upload_picture($request->file('site_icon'), "/uploads/images/");
          }

        } else if( $setting->key == 'site_logo' ) {

          if( $request->hasFile('site_logo') ) {

            if( $setting->value ) {

              Helper::delete_picture( $setting->value, "/uploads/images/logo/");
            }

            $setting->value = $request->site_logo_path;
          }

        }

        $setting->save();
      }
    }

    $message = "Settings Updated Successfully"." ".$check_streaming_url;

    $result = EnvEditorHelper::getEnvValues();

    return response()->json([
      'error' => false,
      'message' => $message
    ]); 
    
  }

  // Crop site logo
  public function cropSiteLogo(Request $request)
  {
    $data = $request->image;

    $image_array_1 = explode(";", $data);
    $image_array_2 = explode(",", $image_array_1[1]);
    $data = base64_decode($image_array_2[1]);
    $fileName = time().'.png';

    // Set profile path
    $site_logo_base_path = '/uploads/images/logo/';

    // Image full path
    $site_logo_full_path = public_path().$site_logo_base_path.$fileName;

    file_put_contents( $site_logo_full_path, $data );    

    echo Helper::web_url().$site_logo_base_path.$fileName;
  }
}

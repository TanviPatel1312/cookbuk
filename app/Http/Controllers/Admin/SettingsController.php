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

class SettingsController extends Controller {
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
    $settings = Settings::all();
    $check_streaming_url = "";

    if( $settings ) {
      foreach( $settings as $setting ) {
        $key = $setting->key;

        if( $setting->key == 'site_name') {

          if( $request->has('site_name') ) {

            $setting->value = $request->site_name;

            $site_name = preg_replace('/[^A-Za-z0-9\-]/', '', $request->site_name);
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

            $setting->value = Helper::normal_upload_picture($request->file('site_logo'), "/uploads/images/logo/");
            // $setting->value = $request->site_logo_path;
          }

        }

        $setting->save();
      }
    }

    $message = "Settings Updated Successfully"." ".$check_streaming_url;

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

  // Save revenue setting admin
  public function revenue_settings(Request $request)
  {
    // echo "<pre>";print_r( $request->all() );die;
    $settings = Settings::all();
    $check_streaming_url = "";

    if( $settings ) {
      foreach( $settings as $setting ) {
        $key = $setting->key;

        if( $setting->key == 'admin_commission') {
          if( $request->has('admin_commission') ) {
            $setting->value = $request->admin_commission;
          }
        }
        if( $setting->key == 'user_commission') {
          if( $request->has('user_commission') ) {
            $setting->value = $request->user_commission;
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

  // Save tokbox setting admin
  public function tokbox_settings(Request $request)
  {
    $settings = Settings::all();
    $check_streaming_url = "";

    if( $settings ) {
      foreach( $settings as $setting ) {
        $key = $setting->key;

        if( $setting->key == 'tokbox_key') {
          if( $request->has('tokbox_key') ) {
            $setting->value = $request->tokbox_key;
          }
        }
        if( $setting->key == 'tokbox_secret') {
          if( $request->has('tokbox_secret') ) {
            $setting->value = $request->tokbox_secret;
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

  // Save social auth setting admin
  public function socialauth_settings(Request $request)
  {
    $settings = Settings::all();
    $check_streaming_url = "";

    if( $settings ) {
      foreach( $settings as $setting ) {
        $key = $setting->key;

        if( $setting->key == 'fb_client_id') {
          if( $request->has('fb_client_id') ) {
            $setting->value = $request->fb_client_id;
          }
        }

        if( $setting->key == 'fb_client_secret') {
          if( $request->has('fb_client_secret') ) {
            $setting->value = $request->fb_client_secret;
          }
        }

        if( $setting->key == 'fb_call_back') {
          if( $request->has('fb_call_back') ) {
            $setting->value = $request->fb_call_back;
          }
        }

        if( $setting->key == 'google_client_id') {
          if( $request->has('google_client_id') ) {
            $setting->value = $request->google_client_id;
          }
        }

        if( $setting->key == 'google_client_secret') {
          if( $request->has('google_client_secret') ) {
            $setting->value = $request->google_client_secret;
          }
        }

        if( $setting->key == 'google_call_back') {
          if( $request->has('google_call_back') ) {
            $setting->value = $request->google_call_back;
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

  // Save stripe setting admin
  public function stripe_settings(Request $request)
  {
    $settings = Settings::all();
    $check_streaming_url = "";

    if( $settings ) {
      foreach( $settings as $setting ) {
        $key = $setting->key;

        if( $setting->key == 'stripe_secret_key') {
          if( $request->has('stripe_secret_key') ) {
            $setting->value = $request->stripe_secret_key;
          }
        }

        if( $setting->key == 'stripe_publishable_key') {
          if( $request->has('stripe_publishable_key') ) {
            $setting->value = $request->stripe_publishable_key;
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

  // Save email setting admin
  public function email_settings(Request $request)
  {
    $settings = Settings::all();
    $check_streaming_url = "";

    if( $settings ) {
      foreach( $settings as $setting ) {
        $key = $setting->key;

        if( $setting->key == 'mail_driver') {
          if( $request->has('mail_driver') ) {
            $setting->value = $request->mail_driver;
          }
        }

        if( $setting->key == 'mail_host') {
          if( $request->has('mail_host') ) {
            $setting->value = $request->mail_host;
          }
        }

        if( $setting->key == 'mail_port') {
          if( $request->has('mail_port') ) {
            $setting->value = $request->mail_port;
          }
        }

        if( $setting->key == 'mail_username') {
          if( $request->has('mail_username') ) {
            $setting->value = $request->mail_username;
          }
        }

        if( $setting->key == 'mail_password') {
          if( $request->has('mail_password') ) {
            $setting->value = $request->mail_password;
          }
        }

        if( $setting->key == 'mail_encryption') {
          if( $request->has('mail_encryption') ) {
            $setting->value = $request->mail_encryption;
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

  // Save contacts setting admin
  public function contact_settings(Request $request)
  {
    $settings = Settings::all();
    $check_streaming_url = "";

    if( $settings ) {
      foreach( $settings as $setting ) {
        $key = $setting->key;

        if( $setting->key == 'company_email') {
          if( $request->has('company_email') ) {
            $setting->value = $request->company_email;
          }
        }

        if( $setting->key == 'company_mobile') {
          if( $request->has('company_mobile') ) {
            $setting->value = $request->company_mobile;
          }
        }

        if( $setting->key == 'company_address') {
          if( $request->has('company_address') ) {
            $setting->value = $request->company_address;
          }
        }

        if( $setting->key == 'facebook_link') {
          if( $request->has('facebook_link') ) {
            $setting->value = $request->facebook_link;
          }
        }

        if( $setting->key == 'twitter_link') {
          if( $request->has('twitter_link') ) {
            $setting->value = $request->twitter_link;
          }
        }

        if( $setting->key == 'google_plus_link') {
          if( $request->has('google_plus_link') ) {
            $setting->value = $request->google_plus_link;
          }
        }

        if( $setting->key == 'linkedin_link') {
          if( $request->has('linkedin_link') ) {
            $setting->value = $request->linkedin_link;
          }
        }

        if( $setting->key == 'pinterest_link') {
          if( $request->has('pinterest_link') ) {
            $setting->value = $request->pinterest_link;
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

  // Save other setting admin
  public function other_settings(Request $request)
  {
    $settings = Settings::all();
    $check_streaming_url = "";

    if( $settings ) {
      foreach( $settings as $setting ) {
        $key = $setting->key;

        if( $setting->key == 'payment_type' ) {
          if( $request->has('payment_type') ) {
            $setting->value = $request->payment_type;
          }
        }

        if( $setting->key == 'currency' ) {
          if( $request->has('currency') ) {
            $setting->value = $request->currency;
          }
        }

        if( $setting->key == 'default_lang' ) {
          if( $request->has('default_lang') ) {
            $setting->value = $request->default_lang;
          }
        }

        if( $setting->key == 'max_register_age_limit' ) {
          if( $request->has('max_register_age_limit') ) {
            $setting->value = $request->max_register_age_limit;
          }
        }

        if( $setting->key == 'copyright_texts') {
          if( $request->has('copyright_texts') ) {
            $setting->value = $request->copyright_texts;
          }
        }

        if( $setting->key == 'google_analytics') {
          if( $request->has('google_analytics') ) {
            $setting->value = $request->google_analytics;
          }
        }

        if( $setting->key == 'header_scripts') {
          if( $request->has('header_scripts') ) {
            $setting->value = $request->header_scripts;
          }
        }

        if( $setting->key == 'body_scripts') {
          if( $request->has('body_scripts') ) {
            $setting->value = $request->body_scripts;
          }
        }

        if( $setting->key == 'ad_default' ) {

          if( $request->hasFile('ad_path') ) {

            $ad_base_path = '/uploads/ad/';

            if( $setting->value ) {
              Helper::delete_picture( $setting->value, $ad_base_path );
            }

            $file = $request->file('ad_path');
            $fileName = 'default-ad-'.time().'.'.$file->getClientOriginalExtension();

            // Ad full path
            $ad_full_path = public_path().$ad_base_path;

            $file->move( $ad_full_path, $fileName );

            $ad_original_path =  Helper::web_url().$ad_base_path.$fileName;

            $setting->value = $ad_original_path;
          }
        }

        $setting->save();
      }
    }

    $message = "Settings Updated Successfully"." ".$check_streaming_url;

    $result = Setting::get('ad_default');

    return response()->json([
      'error' => false,
      'message' => $message,
      'data' => $result
    ]);    
  }
}

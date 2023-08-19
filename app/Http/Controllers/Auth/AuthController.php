<?php

namespace App\Http\Controllers\Auth;

use App\Timezone;
use App\User;
use Validator;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Foundation\Auth\AuthenticatesAndRegistersUsers;
use Illuminate\Http\Request;
use App\Helpers\Helper;
use Setting;
use Log;
use Auth;
use Exception;
use App\Occupation;
use App\Ethnicities;

class AuthController extends Controller
{
  /*
  |--------------------------------------------------------------------------
  | Registration & Login Controller
  |--------------------------------------------------------------------------
  |
  | This controller handles the registration of new users, as well as the
  | authentication of existing users. By default, this controller uses
  | a simple trait to add these behaviors. Why don't you explore it?
  |
  */

  use AuthenticatesAndRegistersUsers, ThrottlesLogins;

  /**
   * Where to redirect users after login / registration.
   *
   * @var string
  */
  protected $redirectTo = '/';

  protected $redirectAfterLogout = '/login';

  /**
   * The Login form view that should be used.
   *
   * @var string
  */

  // protected $loginView = 'user.auth.login';
  protected $loginView = 'frontend.login';

  /**
   * The Register form view that should be used.
   *
   * @var string
  */
  protected $registerView = 'user.auth.register';


  /**
   * Create a new authentication controller instance.
   *
   * @return void
  */
  public function __construct()
  {
    $this->middleware( $this->guestMiddleware(), ['except' => 'logout'] );
  }

  /**
    * Show the application login form.
    *
    * @return \Illuminate\Http\Response
  */
  public function showLoginForm()
  {
      $user_ip=request()->ip();
      $user_country=ip_info($user_ip, "Country");
      $country_code=ip_info($user_ip, "country_code");
      $timezones = Timezone::orderBy( 'id', 'ASC' )->get()->toArray();
      $user_timezone=getLoginIpTimezone();
      if($user_country=='russia' || $user_country=='Russia'){
          return redirect('/');
      }

    $view = property_exists($this, 'loginView') ? $this->loginView : 'auth.authenticate';

    if( view()->exists( $view ) ) {
      return view($view)->with( 'timezones', $timezones )->with( 'userTimezone', $user_timezone );
    }

    return view('auth.login')->with( 'timezones', $timezones )->with( 'userTimezone', $user_timezone );
  }

  /**
    * Handle a login request to the application.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
  */
  public function login(Request $request)
  {
    // check if email is registered
    $checkEmail = User::where([
      [ 'email', $request->email ]
    ])->get();

    if( $checkEmail->count() == 0 ) {
      return Response()->json([
        'error' => true,
        'message' => tr('email_not_registered')
      ]);
    }
    
    $this->validateLogin($request);

    $credentials = $this->getCredentials($request);
    // echo "<pre>";print_r($credentials);die;

    if( Auth::guard( $this->getGuard() )->attempt( $credentials, 1 ) ) {
      $upduser = User::find( Auth::id() );
      $upduser->timezone = $request->timezone;
      $upduser->save();

      $user = User::find( Auth::id() );
      // echo "<pre>";print_r( $user->toArray() );die;
      
      if( $user->is_active == 'Yes' ) {
        return Response()->json([
          'error' => false,
          'message' => 'Logged in successfully'
        ]);
      }
      else {
        \Auth::logout();
        return Response()->json([
          'error' => true,
          'message' => 'User is inactive!'
        ]);
      }
    } else {
      return Response()->json([
        'error' => true,
        'message' => 'These credentials do not match our records!'
      ]);
    }
  }

  /**
   * Get a validator for an incoming registration request.
   *
   * @param  array  $data
   * @return \Illuminate\Contracts\Validation\Validator
  */
  protected function validator(array $data)
  {
    return Validator::make($data, [
      'name' => 'required|max:255',
      'email' => 'required|email|max:255|unique:users',
      'country'=>'required',
      'state'=>'required',
      'password' => 'required|min:6|confirmed',
      'dob'=>'required',
          // 'age_limit'=>'required'
    ]);
  }

  /**
   * Create a new user instance after a valid registration.
   *
   * @param  array  $data
   * @return User
  */
  public function showRegistrationFormNew()
  {
    $data['occupations'] = Occupation::where([
      [ "id", "!=", 0 ],
      [ "status", 1 ],
    ])->get();

    $data['ethnicities'] = Ethnicities::where([
      [ "id", "!=", 0 ],
      [ "status", 1 ],
    ])->get();

    // echo "<pre>";print_r($data['occupations']->toArray());die;

    // return view('user.auth.register',$data);
    return view( 'frontend.register', $data );
  }


  protected function registerNew(Request $request)
  {
    $unique_id = $this->getRandomUniqueID(20);
      $user_timezone=getLoginIpTimezone();
    $user = User::create([
      'name' => $request->name,
      'unique_id' => $unique_id,
      'email' => $request->email,
      'occupation' => $request->occupation,
      'country' => $request->country,
      'state' => $request->state,
      /*'city' => $request->city,*/
      'password' => \Hash::make($request->password),
      'timezone' => $request->timezone,
      //'timezone' => $user_timezone,
      'picture' => asset('placeholder.png'),
      'chat_picture'=>asset('placeholder.png'),
      'login_by' => 'manual',
      'device_type' => 'web',
      /*'dob' => date('Y-m-d', strtotime($request->dob)),*/
      'is_verified'=>'1',      
      'perminute' => 1,
      'max_minpersession' => 1
    ]);

    \Auth::loginUsingId($user->id);

    return Response()->json([
      'error' => false,
      'message' => 'Registration successfully.'
    ]);
    // return redirect($this->redirectPath())->with('flash_success',"Registration successfully.");

  }    

  protected function create(array $data)
  {        
    $User = User::create([
      'name' => $data['name'],
      'email' => $data['email'],
      'country' => $data['country'],
      'state' => $data['state'],


      'password' => \Hash::make($data['password']),
      'timezone' => $data['timezone'],
      'picture' => asset('placeholder.png'),
      'chat_picture'=>asset('placeholder.png'),
      'login_by' => 'manual',
      'device_type' => 'web',
      'dob' => date('Y-m-d', strtotime($data['dob'])),
      'age_limit'=>$data['age_limit'],
      'is_verified'=>'1'
    ]);

    $User->country = $data['country'];
    $User->state = $data['state'];
    $User->save();
  }

  public function register(Request $request)
  {
    $age_limit = 0;

    if ($request->dob) {
      $dob = date('Y-m-d', strtotime($request->dob));
      $from = new \DateTime($dob);
      $to   = new \DateTime('today');
      $age_limit = $from->diff($to)->y;
    }

    $request->request->add([ 
      'age_limit'=>$age_limit,
    ]);

    $validator = $this->validator($request->all());

    if ($validator->fails()) {
      $this->throwValidationException(
        $request, $validator
      );
    }

    if ($age_limit < 10) {
      return back()->with('flash_error', tr('min_age_error'));
    }

    $user = $this->create( $request->all()  );

    if( Setting::get( 'email_verify_control' ) ) {
      return redirect( $this->redirectPath() )->with( 'flash_error', tr( 'email_verify_alert' ) );
    } else {
      \Auth::loginUsingId($user->id);
      return redirect($this->redirectPath())->with('flash_success', tr('registration_success'));
    }
  }

  protected function authenticated(Request $request, User $user)
  {
    if( \Auth::check() ) {
      if( $user = User::find( \Auth::user()->id ) ) {

        // Check Admin Enabled the email verification
        if( Setting::get( 'email_verify_control' ) ) {
          if( !$user->is_verified ) {
            \Auth::logout();

            // Check the verification code expiry
            Helper::check_email_verification("" , $user, $error);
            return redirect(route('user.login.form'))->with('flash_error', tr('email_verify_alert'));
          }
        }

        $user->token_expiry = Helper::generate_token_expiry();
        $user->login_by = 'manual';
        $user->timezone = $request->has('timezone') ? $request->timezone : '';
        $user->save();
      }   
    };
    return redirect()->intended($this->redirectPath());
  }

  // Generate unique id for group session video
  private function getRandomUniqueID($length)
  {
    $unique_id = Helper::generateRandomString($length);
    
    // check if unique exists in database
    $checkUniqueID = User::where( 'unique_id', $unique_id )->get()->count();

    if( $checkUniqueID == 1 ) {
      return $this->getRandomUniqueID($length);
    } else {
      return $unique_id;
    }
  }

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Socialite;
use App\User;
use App\Occupation;
use App\Ethnicities;
use Hash;
use App\Helpers\Helper;
use DB;
use App\Helpers\AppJwt;
use Carbon\Carbon;
use Session;

class SocialAuthController extends Controller
{
	public function redirect(Request $request)
	{
		return Socialite::driver($request->provider)->redirect();
	}

	public function handleGoogleCallback()
	{
		try {
			$user = Socialite::driver('google')->user();

      // check if same email already exists
      $emailRegistered = User::where([
        [ 'email', $user->email ],
        [ 'login_by', 'manual' ],
      ])->first();

      if( !empty( $emailRegistered ) ) {
        \Session::flash('err_message', 'This email is already registered!');
        return redirect( route( 'user.login.form' ) );
      } else {
        $finduser = User::where( 'social_unique_id', $user->id )->first();

        if( $finduser ) {
          \Auth::loginUsingId( $finduser->id );
          return redirect('/');
        } else {

          $socialid = $user->id;
          $unique_id = $this->getRandomUniqueID(20);

          $data['occupations'] = Occupation::where([
            [ 'id', '!=', 0 ],
            [ 'status', 1 ],
          ])->get();

          $data['ethnicities'] = Ethnicities::where([
            [ 'id', '!=', 0 ],
            [ 'status', 1 ],
          ])->get();

          $data['userData'] = Array
          (
            'name' => $user->name,
            'email' => $user->email,
            'unique_id' => $unique_id,
            'login_by' => 'google',
            'social_unique_id' => $socialid
          );

          return view( 'frontend.register_next_step', $data );
        }
      }

		} catch (\Exception $e) {

			DB::rollBack();

			$timestamp = Carbon::now()->timestamp;
			\Log::emergency("Error Code: " . $timestamp . " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

			return response()->json([
				'error' => true,
				'message' => "Something went wrong",
			]);
		}
	}

	public function handleFacebookCallback()
	{
		try {
			$user = Socialite::driver('facebook')->user();
      // echo "<pre>";print_r( $user );die;

      // check if same email already exists
      $emailRegistered = User::where([
        [ 'email', $user->email ],
        [ 'login_by', 'manual' ],
      ])->first();

      if( !empty( $emailRegistered ) ) {
        \Session::flash('err_message', 'This email is already registered!');
        return redirect( route( 'user.login.form' ) );
      } else {
        $finduser = User::where( 'social_unique_id', $user->id )->first();

      if( $finduser ) {
        \Auth::loginUsingId( $finduser->id );

        return redirect('/');
      } else {

        $socialid = $user->id;
        $unique_id = $this->getRandomUniqueID(20);

        $data['occupations'] = Occupation::where([
          [ 'id', '!=', 0 ],
          [ 'status', 1 ],
        ])->get();

        $data['ethnicities'] = Ethnicities::where([
          [ 'id', '!=', 0 ],
          [ 'status', 1 ],
        ])->get();

        $data['userData'] = Array
        (
          'name' => $user->name,
          'email' => $user->email,
          'unique_id' => $unique_id,
          'login_by' => 'google',
          'social_unique_id' => $socialid
        );

        return view( 'frontend.register_next_step', $data );
      }
      }

		} catch (\Exception $e) {

			DB::rollBack();

			$timestamp = Carbon::now()->timestamp;
			\Log::emergency("Error Code: " . $timestamp . " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

			return response()->json([
				'error' => true,
				'message' => "Something went wrong",
			]);
		}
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

  protected function registerNextStep(Request $request)
  {
    $user = User::create([
      'name' => $request->name,
      'unique_id' => $request->unique_id,
      'email' => $request->email,
      'occupation' => $request->occupation,
      'country' => $request->country,
      'state' => $request->state,
      'city' => $request->city,
      'timezone' => $request->timezone,
      'picture' => asset('placeholder.png'),
      'chat_picture'=>asset('placeholder.png'),
      'login_by' => $request->login_by,
      'social_unique_id' => $request->social_unique_id,
      'device_type' => 'web',
      'dob' => date('Y-m-d', strtotime( $request->dob )),
      'is_verified'=>'1',
      'perminute' => 1,
      'max_minpersession' => 1,
    ]);

    \Auth::loginUsingId($user->id);

    return Response()->json([
      'error' => false,
      'message' => 'Registration successfully.'
    ]);
  }

	public function callback(Request $request ,$provider)
	{
		if($provider == "twitter") {

			if($request->has('denied')) {

				return redirect('/')->with('flash_error' ,tr('permission_denied'));

			}

		} else {

			if(!$request->has('code') || $request->has('denied')) {
				return redirect('/')->with('flash_error' , tr('permission_denied'));

			}

		}

		if($provider == "twitter") {
			
			$social_user = \Socialite::driver($provider)->user();
			
		} else {

			$social_user = \Socialite::driver($provider)->stateless()->user();

		}

		if(count($social_user) > 0) {

			$user = new User;

			$check_user = [];

			$user->email = "social".uniqid()."@streamhash.com";

			// Check the social login has email 

			if($social_user->email) {

				// Check the record exists

				$check_user = User::where('email',$social_user->email)->first();

				if(!$check_user) {
					$user->email = $social_user->email;
				}

			} else {
				
				// Check social unique ID Already exists
				
				// $user = User::where('social_unique_id' , $social_user->id)->where('login_by' , $provider)->first();

				$check_user = User::where('social_unique_id' , $social_user->id)->first();

				if($social_user->email && !User::where('email',$social_user->email)->first()) {

					$user->email = $social_user->email;

				}

			}

			if($check_user) {

				$user = $check_user;
			}

			$user->social_unique_id = $social_user->id;

			$user->login_by = $provider;

			if($social_user->name) {
				$user->name = $social_user->name;
			} else {
				$user->name = "Dummy";
			}

			// Save Dummy details

			$user->picture =  asset('placeholder.png');

			if(in_array($provider, array('facebook','twitter'))) {

				if($social_user->avatar_original) {
					$user->picture = $social_user->avatar_original;
				}

			}

			$user->chat_picture = $user->picture;

			$user->is_verified = 1;

			$user->token_expiry = Helper::generate_token_expiry();

	        // $user->token = Helper::generate_token_expiry();

			$user->password = Hash::make($social_user->id);
			
			$user->save();

			if($user) {

				auth()->login($user);
			}

			return redirect()->route('user.dashboard');

		} else {
			return back()->with('flash_error' , tr('something_error'));
		}
	}
}

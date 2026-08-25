<?php

namespace App\Http\Controllers;
use App\UserRecipe;
use App\UserVideo;
use Illuminate\Http\Request;
use App\Repositories\VideoTapeRepository as VideoRepo;
use App\Http\Requests;
use App\Helpers\Helper;
use App\Settings;
use App\User;
use Auth;
use Hash;
use DB;
use Illuminate\Support\Facades\Crypt;
//use Illuminate\Validation\Validator;

use Validator;
use View;
use Setting;
use Exception;
use Log;
use App\Occupation;
use App\Ethnicities;
use App\State;
use App\City;
use App\Country;
use App\Cuisine;
use App\Diet;
use App\Dish;
use App\Meal;
use Carbon\Carbon;
use DateTime;
use App\Traits\CategoriesTrait;
use File;
use Intervention\Image\ImageManagerStatic as Image;
use App\UserPortfolio;
use App\RecipeByDiet;
use App\RecipeByMeal;
use App\RecipeByCuisine;

class ProfileController extends Controller {
    protected $UserAPI;
    protected $Paypal;
    protected $pfolio_base_path;
    protected $recipe_base_path;
    protected $video_base_path;
    use CategoriesTrait;

    public function __construct(UserApiController $API, Request $request)
    {
        $this->apiKey = Setting::get('tokbox_key');
        $this->apiSecret = Setting::get('tokbox_secret');
        $this->pfolio_base_path = '/uploads/images/portfolio/';
        $this->video_base_path = '/uploads/videos/';
        $this->recipe_base_path = '/uploads/images/recipes/';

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

    // Redirect tot change password page
    public function profile_change_password(Request $request)
    {
        $header_categories = $this->getHeaderCategories();

        return view('frontend.user.account.change-password')
            ->with('page' , 'profile')
            ->with('subPage' , 'user-change-password')
            ->with('header_categories' , $header_categories);
    }

    public function profile_save_password(Request $request)
    {
        $user = User::find( Auth::id() );
        // echo "<pre>";print_r($user->toArray());die;

        if( Hash::check( $request->old_password, $user->password ) ) {
            $user->password = \Hash::make( $request->password );
            $user->save();
            $response_array = array
            (
                'error' => false,
                'message' => tr('password_success')
            );

            return response()->json( $response_array, 200 );
        } else {
            $response_array = array
            (
                'error' => true,
                'message' => Helper::get_error_message(131)
            );
            return response()->json( $response_array );
        }
    }

    public function getStateByCountryId($country_id)
    {
        $states = State::where([
            [ 'country_id', $country_id ],
            [ 'id', '!=', 0 ],
        ])->get()->toArray();

        if( count( $states ) > 0 ) {
            return response()->json([
                'error' => false,
                'data' => $states
            ], 200);
        } else {
            return response()->json([
                'error' => true,
                'data' => array()
            ]);
        }
    }

    /**
     * Show Edit profile Page
     */
    public function update_profile(Request $request)
    {
        $header_categories = $this->getHeaderCategories();

        $request->request->add([
            'id' => \Auth::user()->id,
            'token' => \Auth::user()->token,
            'device_token' => \Auth::user()->device_token,
            'age'=>\Auth::user()->age_limit,
        ]);

        $wishlist = $this->UserAPI->wishlist_list($request)->getData();

        $occupations = Occupation::where([
            [ "id", "!=", 0 ],
            [ "status", 1 ],
        ])->get();

        $ethnicities = Ethnicities::where([
            [ "id", "!=", 0 ],
            [ "status", 1 ],
        ])->get();

        $countries = Country::where([
            [ 'id', '!=', 0 ],
            ['status',1]
        ])->get()->toArray();

        $states = State::where([
            [ 'id', '!=', 0 ]
        ])->get()->toArray();

        $portfolio = UserPortfolio::where([
            [ 'user_id', Auth::id() ]
        ])->get()->toArray();

        $videos = UserVideo::where([
            [ 'user_id', Auth::id() ]
        ])->get()->toArray();

        return view('frontend.user.account.e-profile')
            ->with('wishlist', $wishlist)
            ->with('occupations' , $occupations)
            ->with('countries' , $countries)
            ->with('states' , $states)
            ->with('ethnicities' , $ethnicities)
            ->with('portfolio' , $portfolio)
            ->with('videos' , $videos)
            ->with('header_categories' , $header_categories);

    }

    // Check if email exists already
    public function checkEmail( Request $request )
    {
        $email = $request['email'];
        $id = $request['id'];

        if( $id == '' ) {
            $check = User::where( 'email', $email )->get()->toArray();
        } else {
            $check = User::where([
                [ 'id', '!=', $id ],
                [ 'email', $email ]
            ])->get()->toArray();
        }

        if( count($check) == 1 ) {
            echo json_encode(FALSE);die;
        }
        else {
            echo json_encode(TRUE);die;
        }
    }

    public function profile_save(Request $request)
    {
        try {

            DB::beginTransaction();
            $user = User::find( Auth::id() );

            if( $user ) {
                if( $request->name != '' ) {
                    $user->name = $request->name;
                }

                if( $request->dob != '' ) {
                    $user->dob = date( 'Y-m-d', strtotime( $request->dob ) );
                }

                if( $request->country != '' ) {
                    $user->country = $request->country;
                }

                if( $request->state != '' ) {
                    $user->state = $request->state;
                }

                if( $request->email != '' ) {
                    $user->email = $request->email;
                }

                if( $request->occupation != '' ) {
                    $user->occupation = $request->occupation;
                }

                if( $request->city != '' ) {
                    $user->city = $request->city;
                }

                if( $request->description != '' ) {
                    $user->description = $request->description;
                }

                if( $request->area_of_expertise != '' ) {
                    $user->area_of_expertise = $request->area_of_expertise;
                }

                if( $user->dob ) {
                    $from = new \DateTime( $user->dob );
                    $to   = new \DateTime( 'today' );
                    $user->age_limit = $from->diff($to)->y;
                }

                if( $user->age_limit < 10 ) {
                    $response_array = [ 'error' => true , 'message' => tr('min_age_error') ];
                    return response()->json($response_array , 200);
                }

                $files = $request->file('portfolio');

                // Upload picture
                if( $files[0] != "" ) {
                    $p_count = 0;
                    foreach( $files as $file ) {

                        // Set portfolio base path
                        $portfolio_path = Helper::normal_upload_picture( $file, $this->pfolio_base_path );
                        $portfolio = new UserPortfolio();
                        $portfolio->user_id = Auth::id();
                        $portfolio->portfolio_path = $portfolio_path;
                        $portfolio->save();
                    }
                }

                $user->save();
                DB::commit();

                $response_array = [ 'error' => false , 'message' => tr('profile_updated') ];
                return response()->json($response_array);

            } else {
                return response()->json([
                    'error' => true,
                    'message' => tr('user_record_not_found')
                ], 200);
            }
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

    /**
     * Show the profile page.
     */
    public function profile()
    {
        $header_categories = $this->getHeaderCategories();

        $user = Auth::user();

        $area_of_expertise = $user->area_of_expertise != "" ? explode( ",", $user->area_of_expertise ) : array();
        $user_portfolio = UserPortfolio::where( "user_id", $user->id )->get()->toArray();
        $user_video = UserVideo::where( "user_id", $user->id )->orderby('created_at','DECS')->limit(9)->get()->toArray();
        $user_recipes = UserRecipe::where( "user_id", $user->id )->orderby('created_at','DECS')->limit(9)->get()->toArray();

        $encrypt_id= Crypt::encrypt( $user->id);

        return view('frontend.user.account.profile')
            ->with('user', $user)
            ->with('encrypt_id', $encrypt_id)
            ->with('area_of_expertise', $area_of_expertise)
            ->with('user_portfolio', $user_portfolio)
            ->with('user_video', $user_video)
            ->with('user_recipes', $user_recipes)
            ->with('header_categories', $header_categories);
    }

    public function userProfile($user_id)
    {
        $user_id = Crypt::decrypt($user_id);

        $header_categories = $this->getHeaderCategories();

        $user=User::find($user_id);

        $area_of_expertise = $user->area_of_expertise != "" ? explode( ",", $user->area_of_expertise ) : array();

        $user_portfolio = UserPortfolio::where( "user_id", $user->id )->get()->toArray();
        $user_video = UserVideo::where( "user_id", $user->id )->orderby('created_at','DECS')->get()->toArray();
        $user_recipes = UserRecipe::where( "user_id", $user->id )->orderby('created_at','DECS')->get()->toArray();

        return view('frontend.user.account.user_profile')
            ->with('user', $user)
            ->with('area_of_expertise', $area_of_expertise)
            ->with('user_portfolio', $user_portfolio)
            ->with('user_video', $user_video)
            ->with('user_recipes', $user_recipes)
            ->with('header_categories', $header_categories);
    }

    public function userVideos($user_id)
    {
		// dd(phpinfo());
        $user_id = Crypt::decrypt($user_id);

        $header_categories = $this->getHeaderCategories();

        $user=User::find($user_id);
        $user_videos = UserVideo::where( "user_id", $user->id )->orderby('created_at','DECS')->get()->toArray();
        $diet = Diet::all()->toArray();
        $dish = Dish::all()->toArray();
        $meal = Meal::all()->toArray();
        $cuisine = Cuisine::all()->toArray();
        
        return view('frontend.user.account.user_video')
            ->with('user', $user)
            ->with('user_id',$user_id)
            ->with('user_videos', $user_videos)
            ->with('header_categories', $header_categories)
            ->with(['diet' => $diet, 'dish'=> $dish,'meal'=>$meal,'cuisine'=>$cuisine]);
    }

    public function userAddVideos( )
    {
        $occupations = Occupation::all()->toArray();
     
        return response()->json([
            'error' => false,
            'category' => $occupations,
        ]);
    }

    public function userRecipes()
    {
        //$id = Crypt::decrypt($user_id);
        $id=Auth::id();
        $user_id = Crypt::encrypt($id);
        $header_categories = $this->getHeaderCategories();

        $user=User::find($id);
        $user_recipes = UserRecipe::where( "user_id", $user->id )->orderby('created_at','DECS')->get()->toArray();

        return view('frontend.user.account.user_recipe')
            ->with('user', $user)
            ->with('user_id',$id)
            ->with('encryted_id',$user_id)
            ->with('user_recipes', $user_recipes)
            ->with('header_categories', $header_categories);
    }

    public function userPortfolio()
    {
        $id=Auth::id();
        $user_id = Crypt::encrypt($id);
        $user=User::find($id);
        $user_portfolio = UserPortfolio::where( "user_id", $user->id )->get()->toArray();

        return view('frontend.user.account.user_portfolio')
            ->with('user', $user)
            ->with('user_portfolio',$user_portfolio);
    }
    /*public function userAddRecipes( )
    {
        $occupations = Occupation::all()->toArray();
        return response()->json([
            'error' => false,
            'category' => $occupations,
        ]);
    }*/

    public function userAddRecipes(Request $request)
    {
        $occupations = Occupation::all()->toArray();
        $diet = Diet::all()->toArray();
        $dish = Dish::all()->toArray();
        $meal = Meal::all()->toArray();
        $cuisine = Cuisine::all()->toArray();
        $data['occupations']=$occupations;
        return view('frontend.user.account.add_recipe')->with( ['diet' => $diet, 'dish'=> $dish,'meal'=>$meal,'cuisine'=>$cuisine]);
    }

    public function addPortfolio(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = User::find( Auth::id() );

            if($user) {
                $files = $request->file('portfolio');
                // Upload picture
                if( $files[0] != "" ) {
                    $p_count = 0;
                    foreach( $files as $file ) {
                        // Set portfolio base path
                        $portfolio_path = Helper::normal_upload_picture( $file, $this->pfolio_base_path );
                        $portfolio = new UserPortfolio();
                        $portfolio->user_id = Auth::id();
                        $portfolio->portfolio_path = $portfolio_path;
                        $portfolio->save();
                    }
                }
                $user->save();
                DB::commit();

                $response_array = [ 'error' => false , 'message' => tr('portfolio_added') ];
                return response()->json($response_array);

            } else {
                return response()->json([
                    'error' => true,
                    'message' => tr('user_record_not_found')
                ], 200);
            }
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
    public function addHashtag(Request $request)
    {
        try {

            DB::beginTransaction();
            $user = User::find( Auth::id() );

            if( $user ) {
                if( $request->area_of_expertise != '' ) {
                    $user->area_of_expertise = $request->area_of_expertise;
                }
                $user->save();
                DB::commit();

                $response_array = [ 'error' => false , 'message' => tr('profile_updated') ];
                return response()->json($response_array);

            } else {
                return response()->json([
                    'error' => true,
                    'message' => tr('user_record_not_found')
                ], 200);
            }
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
    public function addRecipe(Request $request)
    {
        DB::beginTransaction();
             
        // serialize
        $model = new UserRecipe();
        $model->user_id = $request->id;
        $model->title = $request->title;
        $model->category_id = '1';
        $model->prep_time = $request->prep_time;
        $model->cook_time = $request->cook_time;
        $model->cool_time = $request->cool_time;
        $model->total_time = intval($request->prep_time+$request->cook_time+$request->cool_time);
        $model->course = $request->course;
        $model->servings = $request->servings;
        $model->calories = $request->calories;
        $model->equipment = $request->equipment_data;
        $model->ingredients = $request->ingredient_data;
        $model->instructions = $request->instruction_data;
        $model->nutrition = $request->nutrition_data;
        $model->spice_level = $request->select_spice_level;
        $model->dish = $request->dish;

       $image = $request->file('image');
        // Upload Feature Image
        if( $request->hasFile('image') ) {
            $recipe_path = Helper::normal_upload_picture( $image, $this->recipe_base_path );
            $model->feature_image = $recipe_path;
        }
        if( $model->save() ) {
            $mealData = $request->meal;
            $cuisineData = $request->cuisine;
            $dietData = $request->diet;
            $dietArray = [];
            $mealArray = [];
            $cuisineArray = [];
            foreach($dietData as $diet)
            {
                $data = [
                    'user_recipe_id' =>$model->id,
                    'diet_id' => $diet
                ];
                $dietArray[]=$data;
            }
            RecipeByDiet::insert($dietArray);
            foreach($mealData as $meal)
            {
                $data = [
                    'user_recipe_id' =>$model->id,
                    'meal_id' => $meal
                ];
                $mealArray[]=$data;
            }
            RecipeByMeal::insert($mealArray);
            foreach($cuisineData as $cuisine)
            {
                $data = [
                    'user_recipe_id' =>$model->id,
                    'cuisine_id' => $cuisine
                ];
                $cuisineArray[]=$data;
            }
            RecipeByCuisine::insert($cuisineArray);
            DB::commit();

            return response()->json([
                'error' => false,
                'message' => 'Recipe uploaded successfully'
            ]);
        } else {
            return response()->json([
                'error' => true,
                'message' => "Something went wrong, Please try again!"
            ]);
        }
    }
    public function editRecipe($id)
    {
        $rid=Crypt::decrypt($id);
        $recipe = UserRecipe::with(['diets','meals','cuisines'])->where('id',$rid)->first()->toArray();
        $occupations = Occupation::where([
            [ "id", "!=", 0 ],
            [ "status", 1 ],
        ])->get();
        $dietArray = [];
        foreach($recipe['diets'] as $dietData)
        {
            $data = $dietData['diet_name'];
            $dietArray[]= $data;
        }
        $mealArray = [];
        foreach($recipe['meals'] as $mealData)
        {
            $data = $mealData['meal_name'];
            $mealArray[]= $data;
        } 
        $cuisineArray = [];
        foreach($recipe['cuisines'] as $cuisineData)
        {
            $data = $cuisineData['cuisine_name'];
            $cuisineArray[]= $data;
        }
        $dish = Dish::get();
        $diet = Diet::all()->toArray();
        $meal = Meal::all()->toArray();
        $cuisine = Cuisine::all()->toArray();    
        return view('frontend.user.account.edit_recipe')
            ->with('recipe', $recipe)
            ->with('occupations' , $occupations)
            ->with(['dish'=>$dish,'diet'=>$diet,'dietArray'=>$dietArray,'mealArray'=>$mealArray,'meal'=>$meal,'cuisine'=>$cuisine,'cuisineArray'=>$cuisineArray]);

    }
    public function viewRecipe($id)
    {
        $rid=Crypt::decrypt($id);
        $recipe = UserRecipe::with(['diets','meals','cuisines'])->where('id',$rid)->first()->toArray();
        $dietArray = [];
        foreach($recipe['diets'] as $dietData)
        {
            $data = $dietData['diet_name'];
            $dietArray[]= $data;
        }

        $mealArray = [];
        foreach($recipe['meals'] as $mealData)
        {
            $data = $mealData['meal_name'];
            $mealArray[]= $data;
        } 
        
        $cuisineArray = [];
        foreach($recipe['cuisines'] as $cuisineData)
        {
            $data = $cuisineData['cuisine_name'];
            $cuisineArray[]= $data;
        }
        
        return view('frontend.user.account.view_recipe')
            ->with('recipe', $recipe)->with('encrypt_id',$id)
            ->with(['dietArray'=>$dietArray,'mealArray'=>$mealArray,'cuisineArray'=>$cuisineArray]);
    }

    public function viewPortfolio($id)
    {
        $pid=Crypt::decrypt($id);

        $portfolio = UserPortfolio::where("id", $pid )->get()->toArray();
        return view('frontend.user.account.view_portfolio')
            ->with('portfolio', $portfolio)->with('encrypt_id',$id);
    }
    public function updateRecipe(Request $request){
        DB::beginTransaction();
        $model = UserRecipe::with(['diets','meals','cuisines'])->find($request->edit_id);
        $model->title = $request->title;
        $model->category_id = $request->select_category;
        $model->prep_time = $request->prep_time;
        $model->cook_time = $request->cook_time;
        $model->cool_time = $request->cool_time;
        $model->total_time = intval($request->prep_time+$request->cook_time+$request->cool_time);
        $model->servings = $request->servings;
        $model->calories = $request->calories;
        $model->equipment = $request->equipment_data;
        $model->ingredients = $request->ingredient_data;
        $model->instructions = $request->instruction_data;
        $model->nutrition = $request->nutrition_data;
        $model->spice_level = $request->select_spice_level;
        $model->dish = $request->dish;
   
        $image = $request->file('image');
        // Upload Feature Image
        if( $request->hasFile('image') ) {
            // delete old image if exists
            if( !empty( $model->feature_image ) ) {
                Helper::delete_picture( $model->feature_image, $this->recipe_base_path );
            }
            $recipe_path = Helper::normal_upload_picture( $image, $this->recipe_base_path );
            $model->feature_image = $recipe_path;
        }

        if($model->save()) {
            if(!empty($request->diet))
            {
                RecipeByDiet::where('user_recipe_id',$request->edit_id)->delete();
                $dietArray = [];
                foreach($request->diet as $diet)
                {
                    $data = [
                        'user_recipe_id' =>$request->edit_id,
                        'diet_id' => $diet
                    ];
                    $dietArray[]=$data;
                }
                RecipeByDiet::insert($dietArray);
            }
            if(!empty($request->meal))
            {
                RecipeByMeal::where('user_recipe_id',$request->edit_id)->delete();
                $mealArray = [];
                foreach($request->meal as $meal)
                {
                    $data = [
                        'user_recipe_id' =>$request->edit_id,
                        'meal_id' => $meal
                    ];
                    $mealArray[]=$data;
                }
                RecipeByMeal::insert($mealArray);
            }
            if(!empty($request->cuisine))
            {
                RecipeByCuisine::where('user_recipe_id',$request->edit_id)->delete();
                $cuisineArray = [];
                foreach($request->cuisine as $cuisine)
                {
                    $data = [
                        'user_recipe_id' =>$request->edit_id,
                        'cuisine_id' => $cuisine
                    ];
                    $cuisineArray[]=$data;
                }
                RecipeByCuisine::insert($cuisineArray);
            }

            DB::commit();

            return response()->json([
                'error' => false,
                'message' => 'Recipe updated successfully'
            ]);
        } else {
            return response()->json([
                'error' => true,
                'message' => "Something went wrong, Please try again!"
            ]);
        }

    }


    /* Delete recipe */
    public function deleteRecipe( $id )
    {
        $recipe = UserRecipe::find( $id );

        // Set profile path
        $base_path = $this->recipe_base_path;

        if( !empty( $recipe ) ) {

            // Check and delete old pictutre if exists
            if( $recipe->feature_image != '' ) {
                Helper::delete_picture( $recipe->feature_image, $base_path ); // Delete the old pic
            }

            if( $recipe->delete() ) {

                return Response()->json([
                    'error' => false,
                    'message' => 'Recipe deleted successfully.'
                ]);
            } else {
                return Response()->json([
                    'error' => true,
                    'message' => 'Something went wrong!!'
                ]);
            }

        } else {
            return Response()->json([
                'error' => true,
                'message' => 'Recipe not found!'
            ]);
        }
    }
    public function deletePortfolio($id)
    {
        $image = UserPortfolio::find( $id );

        // Set profile path
        $base_path = $this->pfolio_base_path;

        if( !empty( $image ) ) {

            // Check and delete old pictutre if exists
            if( $image->feature_image != '' ) {
                Helper::delete_picture( $image->feature_image, $base_path ); // Delete the old pic
            }

            if( $image->delete() ) {

                return Response()->json([
                    'error' => false,
                    'message' => 'Image deleted successfully.'
                ]);
            } else {
                return Response()->json([
                    'error' => true,
                    'message' => 'Something went wrong!!'
                ]);
            }

        } else {
            return Response()->json([
                'error' => true,
                'message' => 'Image not found!'
            ]);
        }
    }
    public function deleteHashtag(Request $request)
    {
        $user = User::find( Auth::id() );
        $data = $user->area_of_expertise;
        $data = explode(',', $data);
        // $checkValue = in_array($request->hashtag,$data);
        if (($key = array_search($request->hashtag, $data)) !== false) {
            unset($data[$key]);
        }
        $data = implode(',',$data);
        $user->area_of_expertise = $data;
        $user->save();
        if($user->save() ) {
            DB::commit();

            return response()->json([
                'error' => false,
                'message' => 'HashTag deleted'
            ]);
        } else {
            return response()->json([
                'error' => true,
                'message' => "Something went wrong, Please try again!"
            ]);
        }

    }
    // Add videos in user profile
    public function addVideo(Request $request)
    {   
        DB::beginTransaction();
        $model = new UserVideo();
        $model->user_id = $request->user_id;
        $model->title = $request->title;
        $model->category_id = $request->select_category;
        $model->dish = $request->dish;
        $model->meal = implode(',',$request->meal);
        $model->diet = implode(',',$request->diet);
        $model->cuisine = implode(',',$request->cuisine);
        // $model->video_path = $request->video;
        $video = $request->file('video');
        // dd($video);
        // Upload Video
        if($request->file('video') ) {
            $portfolio_path = Helper::videoUpload( $video, $this->video_base_path );
            $model->video_path = $portfolio_path;
        }
        if( $model->save() ) {
            DB::commit();

            return response()->json([
                'error' => false,
                'message' => 'Video uploaded successfully'
            ]);
        } else {
            return response()->json([
                'error' => true,
                'message' => "Something went wrong, Please try again!"
            ]);
        }

    }

    public function add_history(Request $request)
    {
        if(Auth::check()) {
            $request->request->add([
                'id' => \Auth::user()->id,
                'token' => \Auth::user()->token,
                'device_token' => \Auth::user()->device_token,
                'video_tape_id' => $request->video_tape_id
            ]);
        }

        $response = $this->UserAPI->add_history($request)->getData();

        if($response->success) {
            $response->message = Helper::get_message(118);
        } else {
            $response->success = false;
            $response->message = tr('something_error');
        }
        $response->status = $request->status;
        return response()->json($response);
    }

    public function watch_count(Request $request)
    {
        if( $video = VideoTape::where('id',$request->video_tape_id)->where('status',1)->where('video_tapes.is_approved' , 1)->first() ) {

            \Log::info("ADD History - Watch Count Start");
            $user_id = Auth::check() ? Auth::user()->id : 0;

            if($video->getVideoAds) {
                \Log::info("getVideoAds Relation Checked");
                if ($video->getVideoAds->status) {
                    \Log::info("getVideoAds Status Checked");

                    // User logged in or not
                    if ($user_id) {
                        if ($video->user_id != $user_id) {

                            // Check the video view count reached admin viewers count, to add amount for each view
                            if ($video->user_id != Auth::user()->id) {
                                if($video->watch_count >= Setting::get('viewers_count_per_video') && $video->ad_status) {
                                    \Log::info("Check the video view count reached admin viewers count, to add amount for each view");
                                    $video_amount = Setting::get('amount_per_video');
                                    $video->amount += $video_amount;
                                    add_to_redeem($video->user_id , $video_amount);
                                    \Log::info("ADD History - add_to_redeem");
                                } else {
                                    \Log::info("ADD History - NO REDEEM");
                                }
                            }
                        }
                    }
                }
            }
            $video->watch_count += 1;
            $video->save();
            \Log::info("ADD History - Watch Count Start completed");
            return response()->json(['success'=>true,
                'data'=>['watch_count'=>number_format_short($video->watch_count)]]);
        } else {
            return response()->json(['success'=>false]);
        }
    }

    public function card_details(Request $request)
    {
        $cards = Card::where('user_id', Auth::user()->id)->get();
        $video_id = $request->v_id ? $request->v_id : '';
        $subscription_id = $request->s_id ? $request->s_id : '';

        return view('user.account.cards')->with('page', 'account')
            ->with('subPage', 'cards')
            ->with('cards', $cards)
            ->with('video_id', $video_id)
            ->with('subscription_id', $subscription_id);
    }

    public function payment_card_add(Request $request)
    {
        $last_four = substr($request->number, -4);

        $stripe_secret_key = \Setting::get('stripe_secret_key');

        $response = json_decode('{}');

        if( $stripe_secret_key ) {
            \Stripe\Stripe::setApiKey($stripe_secret_key);
        } else {
            $response->success = false;
            $response->message = tr('adding_cards_not_enabled_application');
            return back()->with('flash_errors', $response);
        }

        try {
            // Get the key from settings table
            $customer = \Stripe\Customer::create([
                "card" => $request->stripeToken,
                "email" => \Auth::user()->email
            ]);

            if( $customer ) {
                $customer_id = $customer->id;
                $cards = new Card;
                $cards->user_id = \Auth::user()->id;
                $cards->customer_id = $customer_id;
                $cards->last_four = $last_four;
                $cards->card_token = $customer->sources->data ? $customer->sources->data[0]->id : "";

                // Check is any default is available
                $check_card = Card::where('user_id', \Auth::user()->id)->first();
                $cards->cvv = $request->cvv;
                $cards->card_name = $request->card_name;
                $cards->month = $request->month;
                $cards->year = $request->year;

                if( $check_card )
                    $cards->is_default = 0;
                else
                    $cards->is_default = 1;

                $cards->save();

                $user = User::find(\Auth::user()->id);

                if( $user && $cards->is_default ) {
                    $user->payment_mode = 'card';
                    $user->card_id = $cards->id;
                    $user->save();
                }

                $response_array = array('success' => true);
                $response_code = 200;
            } else {
                $response->message('Could not create client ID');
            }
        } catch( Exception $e ) {
            return back()->with('flash_error' , $e->getMessage());
        }

        if( $request->video_id ) {
            return redirect(route('user.subscription.ppv_invoice', $request->video_id))->with('flash_success', tr('successfully_created'));
        } else if( $request->subscription_id ) {
            return redirect(route('user.subscription.invoice', ['s_id'=>$request->subscription_id]))->with('flash_success', tr('successfully_created'));
        }
        return back()->with('flash_success', tr('successfully_created'));
    }

    public function payment_card_default(Request $request)
    {
        $request->request->add([
            'id' => \Auth::user()->id,
            'token' => \Auth::user()->token,
        ]);

        $response = $this->UserAPI->default_card($request)->getData();

        if($response->success) {
            $message = tr('card_default_success');
            $type = "flash_success";
        } else {
            $message = tr('unkown_error');
            $type = "flash_error";
        }

        return back()->with($type, $message);
    }

    public function payment_card_delete(Request $request)
    {
        $request->request->add([
            'id' => \Auth::user()->id,
            'token' => \Auth::user()->token,
        ]);

        $response = $this->UserAPI->delete_card($request)->getData();

        if($response->success) {

            $message = $response->message;

            $type = "flash_success";

        } else {
            $message = $response->error_messages;
            $type = "flash_error";
        }

        return back()->with($type, $message);
    }

    public function payment_update_default(Request $request)
    {
        $this->validate($request, [
            'payment_mode' => 'required',
        ]);

        $request->request->add([
            'id' => \Auth::user()->id,
            'token' => \Auth::user()->token,
        ]);

        $response = $this->UserAPI->payment_mode_update($request)->getData();

        if($response->success) {
            $message = tr('card_default_success');
            $type = "flash_success";
        } else {
            $message = tr('unkown_error');
            $type = "flash_error";
        }

        return back()->with($type, $message);
    }

    /**
     * Crop Profile Image
     *
     * @return \Illuminate\Http\Response
     */
    public function imageCropPost(Request $request)
    {
        $data = $request->image;

        $image_array_1 = explode(";", $data);
        $image_array_2 = explode(",", $image_array_1[1]);
        $data = base64_decode($image_array_2[1]);
        $fileName = Helper::file_name().".". 'jpeg';

        // Set profile path
        $profile_base_path = config('settings.profile_picture_folder');
        $profile_chat_path = config('settings.chat_picture_folder');

        $user = User::find( Auth::id() );
        // echo "<pre>";print_r($user->toArray());die;

        // Check and delete old pictutre if exists
        if( $user->picture != '' ) {
            Helper::delete_picture( $user['picture'], $profile_base_path ); // Delete the old pic
            Helper::delete_picture( $user['chat_picture'], $profile_chat_path ); // Delete the old pic
        }

        /*if( !File::exists( $profile_base_path ) ) {
          File::makeDirectory( $profile_base_path, 0777, true );
        }*/

        // Image full path
        $profile_full_path = public_path().$profile_base_path.$fileName;

        file_put_contents( $profile_full_path, $data );

        $user->picture = Helper::web_url().$profile_base_path.$fileName;

        // Set chat picture
        $img = Image::make( $profile_full_path );

        // resize image instance
        $img->resize(60, 60);

        // save image in desired format
        $img->save( public_path().$profile_chat_path.$fileName );

        $user->chat_picture = Helper::web_url().$profile_chat_path.$fileName;

        $user->save();

        echo Helper::web_url().$profile_base_path.$fileName;
    }

    /* Delete profile */
    public function delete_profile()
    {
        $user = User::find( Auth::id() );

        // Set profile path
        $profile_base_path = config('settings.profile_picture_folder');
        $profile_chat_path = config('settings.chat_picture_folder');

        if( !empty( $user ) ) {

            // Check and delete old pictutre if exists
            if( $user->picture != '' ) {
                Helper::delete_picture( $user['picture'], $profile_base_path ); // Delete the old pic
                Helper::delete_picture( $user['chat_picture'], $profile_chat_path ); // Delete the old pic
            }

            $user->deleted_at = date("Y-m-d H:i:s");

            if( $user->save() ) {

                return Response()->json([
                    'error' => false,
                    'message' => 'User deleted successfully.'
                ]);
            } else {
                return Response()->json([
                    'error' => true,
                    'message' => 'Something went wrong!!'
                ]);
            }

        } else {
            return Response()->json([
                'error' => true,
                'message' => 'User not found!'
            ]);
        }
    }

    /* Delete portfolio */
    public function portfolioDelete( $id )
    {
        $portfolio = UserPortfolio::find( $id );

        // Set profile path
        $base_path = $this->pfolio_base_path;

        if( !empty( $portfolio ) ) {

            // Check and delete old pictutre if exists
            if( $portfolio->portfolio_path != '' ) {
                Helper::delete_picture( $portfolio->portfolio_path, $base_path ); // Delete the old pic
            }

            if( $portfolio->delete() ) {

                return Response()->json([
                    'error' => false,
                    'message' => 'Portfolio deleted successfully.'
                ]);
            } else {
                return Response()->json([
                    'error' => true,
                    'message' => 'Something went wrong!!'
                ]);
            }

        } else {
            return Response()->json([
                'error' => true,
                'message' => 'User not found!'
            ]);
        }
    }

    /* Delete video */
    public function videoDelete( $id )
    {
        $video = UserVideo::find( $id );

        // Set profile path
        $base_path = $this->video_base_path;

        if( !empty( $video ) ) {

            // Check and delete old pictutre if exists
            if( $video->video_path != '' ) {
                Helper::delete_picture( $video->video_path, $base_path ); // Delete the old pic
            }

            if( $video->delete() ) {

                return Response()->json([
                    'error' => false,
                    'message' => 'Video deleted successfully.'
                ]);
            } else {
                return Response()->json([
                    'error' => true,
                    'message' => 'Something went wrong!!'
                ]);
            }

        } else {
            return Response()->json([
                'error' => true,
                'message' => 'User not found!'
            ]);
        }
    }
    /* Edit Video */
    public function editVideo($id )
    {
        $session = UserVideo::find( $id );

        if( !empty( $session ) ) {
            return response()->json([
                'error' => false,
                'data' => $session->toArray(),
            ]);
        } else {
            return response()->json([
                'error' => true,
                'data' => Array(),
                'message' => 'Video data does not exists!'
            ]);
        }
    }

    public function updateVideo(Request $request){
        DB::beginTransaction();

        $model = UserVideo::find( $request->edit_id );

        $model->title = $request->edit_title;
        $model->category_id = $request->edit_select_category;
        $model->dish = $request->edit_dish;
        $model->meal = implode(',',$request->edit_meal);
        $model->diet = implode(',',$request->edit_diet);
        $model->cuisine = implode(',',$request->edit_cuisine);
        //$model->timezone = $request->select_timezone;
        if( $request->hasFile('edit_video') ) {
            // delete old video if exists
            if( !empty( $model->video_path ) ) {
                Helper::delete_picture( $model->video_path, $this->video_base_path );
            }
            $file = $request->file('edit_video');
            $video_path = Helper::videoUpload( $file, $this->video_base_path );
            $model->video_path = $video_path;;
        }

        if( $model->save() ) {
            DB::commit();

            return response()->json([
                'error' => false,
                'message' => 'Video updated successfully'
            ]);
        } else {
            return response()->json([
                'error' => true,
                'message' => "Something went wrong, Please try again!"
            ]);
        }

    }
}
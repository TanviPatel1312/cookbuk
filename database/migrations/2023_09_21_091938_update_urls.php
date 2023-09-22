<?php

use App\Ads;
use App\Country;
use App\Festivals;
use App\IngredientCategories;
use App\Settings;
use App\LiveVideo;
use App\Occupation;
use App\User;
use App\UserPortfolio;
use App\UserVideo;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class UpdateUrls extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //festival table
        $str = 'cookswithme.com';
        $str1 = '3.88.229.155';
        $festivals = Festivals::select('id','cover_picture','trailor_video')
            ->get();
        foreach($festivals as $result)
        {
            $cover_pictureUrl = $result->cover_picture;
            $trailor_videoUrl = $result->trailor_video;
            $data = changeMainUrl($cover_pictureUrl);
            $data1 = changeMainUrl($trailor_videoUrl);
            $result->cover_picture = $data;
            $result->trailor_video = $data1;
            $result->save();
        }
        //setting table
        $settings = Settings::select('id','value')->where('value','like','%'.$str.'%')->orWhere('value','like','%'.$str1.'%')->get();
        foreach($settings as $result)
        {
            $url = $result->value;
            $data = changeMainUrl($url);
            $result->value = $data;
            $result->save();
            
        }
        //live_videos
        $liveVideos = LiveVideo::select('id','snapshot','video_url')->get();
        foreach($liveVideos as $result)
        {
            $snapshotUrl = $result->snapshot;
            $videoUrl = $result->video_url;
                $data = changeMainUrl($snapshotUrl);
                $data1 = changeMainUrl($videoUrl);
                $result->snapshot = $data;
                $result->video_url = $data1;
                $result->save();
        }

        //occupations
        $occupations = Occupation::select('id','picture')->get();
        foreach($occupations as $result)
        {
            $url = $result->picture;
            $data = changeMainUrl($url);
            $result->picture = $data;
            $result->save();
        }

        //users
        $users = User::select('id','picture','chat_picture')->get();
        foreach($users as $user)
        {
            $pictureUrl = $user->picture;
            $chatPicUrl = $user->chat_picture;
            $data = changeMainUrl($pictureUrl);
            $data1 = changeMainUrl($chatPicUrl);
            $user->picture = $data;
            $user->chat_picture = $data1;
            $user->save();
        }

        //user_videos
        $uservideos = UserVideo::select('id','video_path')->get();
        foreach($uservideos as $uservideo)
        {
            $url = $uservideo->video_path;
            $data = changeMainUrl($url);
            $uservideo->video_path = $data;
            $uservideo->save();
        }

        //ads
        $ads = Ads::select('id','ad_path')->get();
        foreach($ads as $ad)
        {
            $url = $ad->ad_path;
            $data = changeMainUrl($url);
            $ad->ad_path = $data;
            $ad->save();
        }

        //countries
        $countries = Country::select('id','flag')->get();
        foreach($countries as $country)
        {
            $url = $country->flag;
            $data = changeMainUrl($url);
            $country->flag = $data;
            $country->save();
        }

        //ingredient_categories
        $ingredientCategories = IngredientCategories::select('id','img_path')->get();
        foreach($ingredientCategories as $ingredientCategorie)
        {
            $url = $ingredientCategorie->img_path;
            $data = changeMainUrl($url);
            $ingredientCategorie->img_path = $data;
            $ingredientCategorie->save();
        }

        //user_portfolio
        $userPortfolios = UserPortfolio::select('id','portfolio_path')->get();
        foreach($userPortfolios as $userPortfolio)
        {
            $url = $userPortfolio->portfolio_path;
            $data = changeMainUrl($url);
            $userPortfolio->portfolio_path = $data;
            $userPortfolio->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}

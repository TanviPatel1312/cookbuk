<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Repositories\VideoTapeRepository as VideoRepo;
use App\Http\Requests;
use App\Helpers\Helper;
use App\Settings;
use App\User;
use App\CMS;
use App\FAQ;
use Auth;
use Hash;
use DB;
use Validator;
use View;
use Setting;
use Exception;
use Log;
use Carbon\Carbon;
use DateTime;
use App\Traits\CategoriesTrait;

class CMSController extends Controller {
  protected $UserAPI;
  protected $Paypal;
  use CategoriesTrait;

  public function __construct(UserApiController $API, Request $request)
  {
  }

  // Redirecting to faq page
  public function faq()
  {
    $header_categories = $this->getHeaderCategories();

    $faqs = FAQ::where([
      [ 'status', 1 ],
      [ 'is_deleted', 0 ],
    ])->get()->toArray();

    return view('frontend.cms.faq')
    ->with( 'faqs' , $faqs )
    ->with('header_categories' , $header_categories);
  }

  // Redirecting to terms page
  public function terms()
  {
    $header_categories = $this->getHeaderCategories();
    $terms = CMS::where( 'type', 'term' )->first()->toArray();
    return view('frontend.cms.terms', $terms)
    ->with('header_categories' , $header_categories);
  }

  // Redirecting to privacy page
  public function privacy()
  {
    $header_categories = $this->getHeaderCategories();

    $privacy = CMS::where( 'type', 'privacy' )->first()->toArray();

    return view('frontend.cms.privacy', $privacy)
    ->with('header_categories' , $header_categories);
  }

  // Redirecting to publisher once session over to thank you page
  public function publisherSessionOver()
  {
    $header_categories = $this->getHeaderCategories();

    return view('frontend.cms.publisher_session_over')
    ->with('header_categories' , $header_categories);
  }
}
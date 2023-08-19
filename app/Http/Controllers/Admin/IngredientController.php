<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Requests;
use App\Helpers\Helper;
use Validator;
use Auth;
use Setting;
use Log;
use DB;
use Exception;
use File;
use App\IngredientCategories;
use App\IngredientSubCategories;
use Carbon\Carbon;
use App\Traits\DatatablTrait;

class IngredientController extends Controller {
  use DatatablTrait;

  public function __construct()
  {
    $this->middleware('admin');  
  }

  /******************************************CATEGORIES FUNCTIONS******************************************/
    public function categories()
    {
      return view('admin.ingredients.categories.index');
    }

    // Get main category data for datatable
    public function categoriesList( Request $request )
    {
      $draw = $request->input("draw");
      $start = $request->input("start");
      $length = $request->input("length");

      // Get category data
      $categories = IngredientCategories::where( 'is_deleted', 0 )
      ->orderBy( 'title', 'ASC' )
      ->get()
      ->toArray();
      // echo "<pre>";print_r( $categories );die;

      $data = array();

      foreach( $categories as $key => $value ) {

        $img_path = $value['img_path'] != '' ? $value['img_path'] : asset('placeholder.png');

        $image = '<img src="'.$img_path.'" alt="" class="img-fluid ingredient-thumb-img">';

        $color_code = '<div class="small-square-box" style="background-color:'. $value['color_code'] .'"></div>';

        $active_url = $this->general_status( $value['status'], $value['id'], route('admin.ingredients.categories.changeStatus') );

        $action = '
        <div class="dropdown text-center">
          <i style="font-size: 20px;" class="fa fa-ellipsis-h " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
          <ul class="dropdown-menu  pull-right" aria-labelledby="about-us">
            <li>
              <a class="d-none" href="'.url("admin/ingredient/categories/edit/".$value['id']).'">
                <i class="fa fa-edit"></i> &nbsp; <span class="">Edit</span>
              </a>
            </li>
            <li>
              <a class="d-none delete" href="javascript:void(0)" id="'.$value['id'].'">
                <i class="fa fa-trash"></i> &nbsp; <span class="">Delete</span>
              </a>
            </li>
          </ul>
        </div>';

        $data[] = array(
          $image,
          ucWords( $value['title'] ),
          $color_code,
          date( "m/d/Y H:i:s", strtotime( $value['created_at'] ) ),
          $active_url,
          $action
        );
      }

      $output = array(
        "draw" => $draw,
        "recordsTotal" => count($data),
        "recordsFiltered" => count($data),
        "data" => $data
      );

      echo json_encode($output);
      exit();
    }

    // Occupation add page
    public function createCategory()
    {
      return view('admin.ingredients.categories.create');
    }

    // Crop Image
    public function cropImage( Request $request )
    {
      $data = $request->image;

      $image_array_1 = explode(";", $data);
      $image_array_2 = explode(",", $image_array_1[1]);
      $data = base64_decode($image_array_2[1]);
      $fileName = Helper::file_name().".".'jpeg';

      // Set profile path
      $ing_cat_base_path = "/frontend/images/categories/";

      // Image full path
      $img_full_path = public_path().$ing_cat_base_path.$fileName;

      file_put_contents( $img_full_path, $data );

      echo Helper::web_url().$ing_cat_base_path.$fileName;
    }

    // check category name
    public function checkCategoryName( Request $request )
    {
      $title = $request['title'];
      $id = $request['id'];

      if( $id == '' ) {
        $check = IngredientCategories::where( 'title', $title )->get()->toArray();
      } else {
        $check = IngredientCategories::where([
          [ 'id', '!=', $id ],
          [ 'title', $title ]
        ])->get()->toArray();
      }

      if( count($check) == 1 ) {
        echo json_encode(FALSE);die;
      } 
      else {
        echo json_encode(TRUE);die;
      }
    }

    // Save category data to database
    public function saveCategory( Request $request )
    {
      $title = $request['title'];
      $img_path = $request['img_path'];
      $color_code = $request['color_code'];

      $category = new IngredientCategories();
      $category->title = $title;
      $category->img_path = $img_path;
      $category->color_code = $color_code;
      $category->created_at = date("Y-m-d H:i:s");
      $category->updated_at = date("Y-m-d H:i:s");

      if( $category->save() ) {
        return response()->json([
          'error' => false,
          'message' => "Ingredient category created successfully."
        ]);
      } else {
        return response()->json([
          'error' => true,
          'message' => "Something went wrong!"
        ]);
      }
    }

    // Change category status
    public function changeCategoryStatus(Request $request)
    {
      $statuscode = 400;
      $category = IngredientCategories::findOrFail( $request->id );
      $category->status = $request->status == 'true' ? 1 : 0;

      if( $category->save() ) {
        $statuscode = 200;
      }

      $status = $request->status == 'true' ? 'active' : 'deactivate';
      $message = 'Category status ' . $status . ' successfully.';

      return response()->json(
        [
          'success' => true,
          'message' => $message
        ],
        $statuscode
      );
    }

    // Open category edit page
    public function editCategory($id)
    {
      $data['category'] = IngredientCategories::find($id);
      // echo "<pre>";print_r( $data );die;
      return view( 'admin.ingredients.categories.edit', $data );
    }

    // Update category
    public function updateCategory( Request $request )
    {
      $id = $request['id'];
      $title = $request['title'];
      $picture = $request['img_path'];
      $color_code = $request['color_code'];

      $category = IngredientCategories::findOrFail( $id );

      if( $title != '' ) {
        $category->title = $title;
      }

      if( $color_code != '' ) {
        $category->color_code = $color_code;
      }

      if( $picture != '' ) {
        // delete old picture
        Helper::delete_picture( $category->img_path, "/frontend/images/categories/" );

        $category->img_path = $picture;
      }

      $category->updated_at = date( "Y-m-d H:i:s" );

      if( $category->save() ) {
        return response()->json([
          'error' => false,
          'message' => "Category updated successfully."
        ]);
      } else {
        return response()->json([
          'error' => true,
          'message' => "Something went wrong!"
        ]);
      }
    }

    // Delete category
    public function deleteCategory( $id )
    {
      $category = IngredientCategories::findOrFail( $id );

      if( $category->img_path != '' ) {
        // delete old picture
        Helper::delete_picture( $category->img_path, "/frontend/images/categories/" );
      }

      if( $category->delete() ) {
        return response()->json([
          'error' => false,
          'message' => "Category deleted successfully."
        ]);
      } else {
        return response()->json([
          'error' => true,
          'message' => "Something went wrong!"
        ]);
      }
    }
  /******************************************CATEGORIES FUNCTIONS******************************************/

  /******************************************SUB CATEGORIES FUNCTIONS******************************************/
    public function ingredients()
    {
      return view('admin.ingredients.subcategories.index');
    }

    // Get ingredient data for datatable
    public function ingredientList( Request $request )
    {
      $draw = $request->input("draw");
      $start = $request->input("start");
      $length = $request->input("length");

      // Get category data
      $categories = IngredientSubCategories::where( 'is_deleted', 0 )
      ->orderBy( 'category_id', 'ASC' )
      ->orderBy( 'title', 'ASC' )
      ->get()
      ->map( function( $item ) {

        // get category
        $item->category = '';
        $main_category = IngredientCategories::where( "id", $item->category_id )->first();
        if( !empty( $main_category ) ) {
          $item->category = '<small class="label" style="background-color:'.$main_category->color_code.'">'.$main_category->title.'</small>';
        }

        return $item;
      })
      ->toArray();

      $data = array();

      foreach( $categories as $key => $value ) {

        $active_url = $this->general_status( $value['status'], $value['id'], route('admin.ingredients.subcategories.changeStatus') );

        $action = '
        <div class="dropdown text-center">
          <i style="font-size: 20px;" class="fa fa-ellipsis-h " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
          <ul class="dropdown-menu  pull-right" aria-labelledby="about-us">
            <li>
              <a class="d-none" href="'.url("admin/ingredient/subcategories/edit/".$value['id']).'">
                <i class="fa fa-edit"></i> &nbsp; <span class="">Edit</span>
              </a>
            </li>
            <li>
              <a class="d-none delete" href="javascript:void(0)" id="'.$value['id'].'">
                <i class="fa fa-trash"></i> &nbsp; <span class="">Delete</span>
              </a>
            </li>
          </ul>
        </div>';

        $data[] = array(
          $value['id'],
          ucWords( $value['title'] ),
          $value['category'],
          date( "m/d/Y H:i:s", strtotime( $value['created_at'] ) ),
          $active_url,
          $action
        );
      }

      $output = array(
        "draw" => $draw,
        "recordsTotal" => count($data),
        "recordsFiltered" => count($data),
        "data" => $data
      );

      echo json_encode($output);
      exit();
    }

    // Occupation add page
    public function createIngredient()
    {
      $data['categories'] = IngredientCategories::where([
        [ "status", 1 ],
        [ "is_deleted", 0 ]
      ])->get()->toArray();
      return view( 'admin.ingredients.subcategories.create', $data );
    }

    // Save category data to database
    public function saveIngredient( Request $request )
    {
      $ingredient = new IngredientSubCategories();
      $ingredient->title = $request['title'];
      $ingredient->category_id = $request['category_id'];
      $ingredient->created_at = date("Y-m-d H:i:s");
      $ingredient->updated_at = date("Y-m-d H:i:s");

      if( $ingredient->save() ) {
        return response()->json([
          'error' => false,
          'message' => "Ingredient created successfully."
        ]);
      } else {
        return response()->json([
          'error' => true,
          'message' => "Something went wrong!"
        ]);
      }
    }

    // Change category status
    public function changeIngredientStatus(Request $request)
    {
      $statuscode = 400;
      $category = IngredientSubCategories::findOrFail( $request->id );
      $category->status = $request->status == 'true' ? 1 : 0;

      if( $category->save() ) {
        $statuscode = 200;
      }

      $status = $request->status == 'true' ? 'active' : 'deactivate';
      $message = 'Category status ' . $status . ' successfully.';

      return response()->json(
        [
          'success' => true,
          'message' => $message
        ],
        $statuscode
      );
    }

    // Open category edit page
    public function editIngredient($id)
    {
      $data['categories'] = IngredientCategories::where([
        [ "status", 1 ],
        [ "is_deleted", 0 ]
      ])->get()->toArray();

      $data['ingredient'] = IngredientSubCategories::find($id);
      return view( 'admin.ingredients.subcategories.edit', $data );
    }

    // Update category
    public function updateIngredient( Request $request )
    {
      $id = $request['id'];
      $title = $request['title'];
      $category_id = $request['category_id'];

      $ingredient = IngredientSubCategories::findOrFail( $id );

      if( $title != '' ) {
        $ingredient->title = $title;
      }

      if( $category_id != '' ) {
        $ingredient->category_id = $category_id;
      }

      $ingredient->updated_at = date( "Y-m-d H:i:s" );

      if( $ingredient->save() ) {
        return response()->json([
          'error' => false,
          'message' => "Ingredient updated successfully."
        ]);
      } else {
        return response()->json([
          'error' => true,
          'message' => "Something went wrong!"
        ]);
      }
    }

    // Delete ingredient
    public function deleteIngredient( $id )
    {
      $ingredient = IngredientSubCategories::findOrFail( $id );

      if( $ingredient->delete() ) {
        return response()->json([
          'error' => false,
          'message' => "Ingredient deleted successfully."
        ]);
      } else {
        return response()->json([
          'error' => true,
          'message' => "Something went wrong!"
        ]);
      }
    }
  /******************************************SUB CATEGORIES FUNCTIONS******************************************/

  // search existing array with perticular key => value pair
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

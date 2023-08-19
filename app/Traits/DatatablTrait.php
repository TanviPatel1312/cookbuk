<?php

namespace App\Traits;
use Storage;

trait DatatablTrait {

  public function image($dir , $image , $width='20%' )
  {
    $exist = $dir.'/'.$image ;

    if(is_null($image) || !Storage::disk('public')->exists($exist)) {
      $img_url =   asset('storage/default/picture.jpg');                
    }

    if(!is_null($image) && Storage::disk('public')->exists($exist) ) {
      $img_url =  asset('storage/'.$exist) ;                    
    }

    return '
    <div class="text-center">
    <img src="'.$img_url.'" style="width:'.$width.'" alt="">
    </div>
    ' ;
  }

  public function action($data)
  {
    return view('component.action')->with($data)->render();
  }

  public function status( $isYes, $id , $url , $item=NULL )
  {
    if( ( $isYes == 'yes' || $isYes == 'YES' || $isYes == 'Yes' ) && $isYes !== NULL ) {
      $isYes = '<div class="material-switch">
      <input id="status_'.$id.'" name="status_'.$id.'" class="change-status" data-url="'.$url.'" type="checkbox"  value="'.$id.'"  checked />
      <label for="status_'.$id.'" class="label-success"></label>
      </div>';
    } else {
      $isYes = '<div class="material-switch">
      <input id="status_'.$id.'" name="status_'.$id.'" class="change-status" data-url="'.$url.'" type="checkbox"  value="'.$id.'"   />
      <label for="status_'.$id.'" class="label-success"></label>
      </div>';
    }
    return$isYes;
  }

  public function occupation_status($isYes, $id , $url , $item=NULL )
  {
    if( $isYes == 1 && $isYes !== NULL ) {
      $isYes = '<div class="material-switch">
      <input id="status_'.$id.'" name="status_'.$id.'" class="change-status" data-url="'.$url.'" type="checkbox"  value="'.$id.'"  checked />
      <label for="status_'.$id.'" class="label-success"></label>
      </div>' ;
    }else{
      $isYes = '<div class="material-switch">
      <input id="status_'.$id.'" name="status_'.$id.'" class="change-status" data-url="'.$url.'" type="checkbox"  value="'.$id.'"   />
      <label for="status_'.$id.'" class="label-success"></label>
      </div>' ;
    }
    return$isYes;
  }

  public function faq_status($isYes, $id , $url , $item=NULL )
  {
    if( $isYes == 1 && $isYes !== NULL ) {
      $isYes = '<div class="material-switch">
      <input id="status_'.$id.'" name="status_'.$id.'" class="change-status" data-url="'.$url.'" type="checkbox"  value="'.$id.'"  checked />
      <label for="status_'.$id.'" class="label-success"></label>
      </div>' ;
    }else{
      $isYes = '<div class="material-switch">
      <input id="status_'.$id.'" name="status_'.$id.'" class="change-status" data-url="'.$url.'" type="checkbox"  value="'.$id.'"   />
      <label for="status_'.$id.'" class="label-success"></label>
      </div>' ;
    }
    return$isYes;
  }

  public function general_status( $isYes, $id , $url , $item=NULL )
  {
    if( $isYes == 1 && $isYes !== NULL ) {
      $isYes = '<div class="material-switch">
      <input id="status_'.$id.'" name="status_'.$id.'" class="change-status" data-url="'.$url.'" type="checkbox"  value="'.$id.'"  checked />
      <label for="status_'.$id.'" class="label-success"></label>
      </div>' ;
    }else{
      $isYes = '<div class="material-switch">
      <input id="status_'.$id.'" name="status_'.$id.'" class="change-status" data-url="'.$url.'" type="checkbox"  value="'.$id.'"   />
      <label for="status_'.$id.'" class="label-success"></label>
      </div>' ;
    }
    return$isYes;
  }

  public function checkbox($id)
  {
    return '<label class="ckbx" for="variants_id_'.$id.'" value="'.$id.'">
    <input type="checkbox" class="custome-checkbox is_check" name="ids[]" id="variants_id_'.$id.'" value="'.$id.'">
    <span class="checkmark"></span>
    </label>' ;       
  }

  public function text($item , $class = NULL)
  {
    return  '<p class="'.$class.'">'.$item.'</p>' ;
  }

}   
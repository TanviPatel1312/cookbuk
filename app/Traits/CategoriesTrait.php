<?php

namespace App\Traits;
use Storage;
use App\User;
use App\Occupation;
use Auth;

trait CategoriesTrait
{
  public function getHeaderCategories()
  {
    $data = array();

      // Get all user count
    $total_users = User::where([
      [ 'id', '!=', Auth::id() ],
      [ 'status', 1 ]
    ])->get()->count();

      // Get all user categories/occupations
    $occupations = Occupation::select('id','name')->where([
      [ 'id', '!=', 0 ],
      [ 'status', 1 ]
    ])
    ->get()
    ->map( function( $index ) {
      // get user count per category
      $index->users_per_occupation = User::where([
        [ 'occupation', $index->id ],
        [ 'id', '!=', Auth::id() ]
      ])->get()->count();
      return $index;
    })
    ->toArray();

    $temp = array();
    foreach( $occupations as $key => $row )
    {
      $temp[$key] = $row['users_per_occupation'];
    }
    array_multisort($temp, SORT_DESC, $occupations);

    // for( $i = 0; $i < 7; $i++ ) {
    //   $key = strtoupper( $occupations[$i]['name'] );

    //   $id = $occupations[$i]['id']; 
    //   $count = $occupations[$i]['users_per_occupation'];

    //   $data[$key]['id'] = $id;
    //   $data[$key]['count'] = $count;
    // }
for ($i = 0; $i < min(7, count($occupations)); $i++) {
    $key = strtoupper($occupations[$i]['name']);
    $id = $occupations[$i]['id'];
    $count = $occupations[$i]['users_per_occupation'];

    $data[$key]['id'] = $id;
    $data[$key]['count'] = $count;
}
    $data['all categories']['id'] = 0;
    $data['all categories']['count'] = $total_users;

    // echo "<pre>";print_r( $data );die;
    return $data;
  }
}
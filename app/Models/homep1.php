<?php
namespace App\Models;


class homep1{
    public static function all(){
    return [
        [
            "sn"=>1,
            'desig'=>"Header one",
           'desc'=>"Lorem ipsum dolor sit, amet consectetur adipisicing elit. Qui commodi tenetur dolorem sint eum ex nostrum eligendi, blanditiis, labore perferendis quia id a at inventore quos pariatur ducimus sed ipsam!"
        ],
        [
            "sn"=>2,
            'desig'=>"Header two",
           'desc'=>"Lorem ipsum dolor sit amet consectetur adipisicing elit. Quas, corrupti sequi. Accusamus enim velit adipisci corporis, libero quis inventore nihil suscipit soluta nulla, dignissimos sequi. Tenetur possimus temporibus omnis voluptatum!"
        ]
        ];
}


   public static function find($sn){
    $Items=self::all();
    foreach ($Items as $Item) {
        if($Item['sn']==$sn)
        return $Item;
    }
   }
};


?>




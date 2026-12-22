<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{

public 
    $argoments = [
        ['id'=>'1', 'title'=> 'Blender', 'img'=>'/img/Blender.jpg' , 'content'=> 'Tutti gli articoli riguardanti Blender'],
        ['id'=>'2', 'title'=> 'Zbrush', 'img'=>'/img/zbrush.webp' , 'content'=> 'Tutti gli articoli riguardanti Zbrush'],
        ['id'=>'3', 'title'=> 'Fusion360', 'img'=>'/img/Fusion360.jpg' , 'content'=> 'Tutti gli articoli riguardanti Fusion360'],
        ['id'=>'4', 'title'=> 'Stampante 3D', 'img'=>'/img/Stampante3d.jpg' , 'content'=> 'Tutti gli articoli riguardanti Stamante 3D'],
        ['id'=>'5', 'title'=> 'Social Media', 'img'=>'/img/Socialmedia.jpg' , 'content'=> 'Tutti gli articoli riguardanti Social Media'],

    ];
    

public function services(){
    return view('services', ['argoments' => $this->argoments]);
}


public function articles($id){
    foreach ($this->argoments as $argoment) {
        if ($argoment['id'] == $id) {
            return view('articles', ['argoment'=> $argoment]);
        }
    }

}

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{

    public $teachers = [
        ['id'=>'1', 'name'=> 'Riccardo', 'surname'=> 'Fasoli', 'role'=> 'Blender', 'img'=> '/img/gds.jpg'],
        ['id'=>'2', 'name'=> 'Carmela', 'surname'=> 'Paglionico', 'role'=> 'Zbrush', 'img'=> '/img/Carmela.jpg'],
        ['id'=>'3', 'name'=> 'Andrea', 'surname'=> 'Rotondo', 'role'=> 'Blender', 'img'=> '/img/Rotondo.jpg'],
        ['id'=>'4', 'name'=> 'Andrea', 'surname'=> 'Pirazzini', 'role'=> 'Fusion360', 'img'=> '/img/Pirazzini.jpg'],
        ['id'=>'5', 'name'=> 'Stefano', 'surname'=> 'Modena', 'role'=> 'Stampante 3D', 'img'=> '/img/stefano.jpg'],
    ]; 

    public function homepage() {
    return view('homepage');
}

public function aboutUs() {


    return view('about-us', ['teachers'=> $this->teachers]);
}

public function aboutUsTeacherDetails($id){

    foreach($this->teachers as $teacher){
        if ($teacher['id'] == $id) {
            return view('about-us-teachersDetail', ['teacher'=> $teacher]);
        }
    }

}

public function contacts() {
    return view('contacts');
}
}

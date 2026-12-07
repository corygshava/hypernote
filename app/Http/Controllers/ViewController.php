<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class ViewController extends Controller{
    public $viewmap = [
        'my_notes' => 'profile.my_notes',
        'my_feed' => 'profile.my_feed',
		'my_anonynotes' => 'profile.my_anonynotes'
    ];

    function welcome(Request $req) {
		return view('dashboard');

        if(self::ili()){
        } else {
            // return view('auth.login');
            return redirect('./login');
        }
    }

    public function show_my_notes(Request $req) {
        if(self::ili()){
            return view('profile.my_notes');
        } else {
            $this->showerror($req, 'log in first');
        }
    }

	public function showerror(Request $req,$msg = 'an error occured'){
		$dta = [
			'msg' => $msg,
		];

		return view('error',$dta);
	}

    public function showme(Request $req,$p){
        if(!(isset($this->viewmap[$p]))){
            return $this->showerror($req, 'invalid UI request');
        }

        $view = $this->viewmap[$p];
        if(View::exists($view)){
            return view($view);
        }

        return $this->showerror($req,'Interface not found');
    }
}

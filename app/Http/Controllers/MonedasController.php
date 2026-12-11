<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Monedas;
use Session;
use User;
use Auth;
use Mail;
use PDF;
//use Carbon;

class MonedasController extends Controller
{
    public function index(){
        
    }

    public function show(Request $request){
        
    }

	public function store(Request $request){
        
	}

	public function update(Request $request){
        
	}

	public function delete(Request $request){
        
	}
    
    public function search(Request $request){
        
    }
    
    public function list(){
        $message='';
        $error='';
        $monedas = Monedas::where('state',1)->get();
        $state=1;
        return response()->json(['message'=>$message, 'error'=>$error, 'monedas'=>$monedas,'state'=>$state]);
    }
}

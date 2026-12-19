<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BugModel;
use App\Models\UserModel;

class ReporterController extends BaseController
{
    public function index()
    {
        //
    }

    public function new_bug(){
        if(!session()->get('logged_in')){
            return redirect()->to('login_page/');
        }
        return view('new_bug');
    }

    public function reporter(){
        // sesssion for login
        if(!session()->get('logged_in')){
            return redirect()->to('login_page/');
        }
        return view('reporter');
        }
}

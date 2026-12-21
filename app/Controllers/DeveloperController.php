<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BugModel;

class DeveloperController extends BaseController
{
    public function index()
    {
        //
    }
    public function developer_data(){
        if (!session()->get('logged_in') || session()->get('users_role') !== 'developer'){
            return redirect()->to('login_page');
        }

        $bugModel = new BugModel();

        $bugrecord = $bugModel->orderBy('bugs_id','DESC')->findAll();
        return view('developer',['bugrecords'=>$bugrecord]);
    }

    public function developer_edit($bugs_id){

        $bugRecord = new BugModel();
        $bug = $bugRecord->find($bugs_id);

        return view('developer_edit',['bug'=>$bug]);

    }

    public function developer_update($bugs_id,$bug){
        $bugRecord = new BugModel();
        $bug = $bugRecord->update($bugs_id,$bug);
        return "status updated successfully !";        
    }


}

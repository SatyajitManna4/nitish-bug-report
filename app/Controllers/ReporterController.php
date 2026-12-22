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
        if (!session()->get('logged_in') || session()->get('users_role') !== 'reporter'){
            return redirect()->to('login_page');
        }
        return view('new_bug');
    }

    // public function reporter(){
    //     // sesssion for login
    //     if (!session()->get('logged_in') || session()->get('users_role') !== 'reporter'){
    //         return redirect()->to('login_page');
    //     }
    //     return view('reporter');
    //     }


    public function add_bug(){
        if (!session()->get('logged_in') || session()->get('users_role') !== 'reporter'){
            return redirect()->to('login_page');
        }


        // $rules =[
        //     'bugs_title'=>[
        //         'rules'=>'required|min_length[4]',
        //         'errors'=>[
        //             'required'=>'title is requied',
        //         ],
        //     ],
        //     'bugs_steps_to_reproduce'=>[
        //         'rules'=>'required|min_length[4]',
        //         'errors'=>[
        //             'required'=>'description is requied',
        //         ],
        //     ],

        //     'bugs_severity' => [
        //         'rules'  => 'required|in_list[low,medium,high,critical]',
        //         'errors' => [
        //             'required' => 'Please select a severity level.',
        //             'in_list'  => 'Invalid severity value detected.'
        //         ]
        //     ],
        //     'bugs_status' => [
        //         'rules'  => 'required|in_list[open,claimed,fixed,reopen,closed]',
        //         'errors' => [
        //             'required' => 'Please select a valid status.',
        //             'in_list'  => 'Invalid status value detected.'
        //         ]
        //     ]

        // ];

        


        $rules = [
        'bugs_title' => 'required|min_length[4]',
        'bugs_steps_to_reproduce' => 'required|min_length[4]',
        'bugs_severity' => 'required|in_list[high,low,critical,medium]',
        'bugs_status' => 'required|in_list[open,claimed,fixed,reopen,closed]',
    ];

        if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

        $bugModel = new BugModel();

        $data = [
        'bugs_reporter_id' => session()->get('users_id'),
        'bugs_title' => $this->request->getPost('bugs_title'),
        'bugs_steps_to_reproduce' => $this->request->getPost('bugs_steps_to_reproduce'),
        'bugs_severity' => $this->request->getPost('bugs_severity'),
        'bugs_status' => $this->request->getPost('bugs_status'),
        ];

        $bugModel->insert($data);

        return redirect()->to('reporter')->with('success','bug successfully added !!');
        // return "bug submitted successfully !";

    }

    public function reporter_data(){
        if (!session()->get('logged_in') || session()->get('users_role') !== 'reporter'){
            return redirect()->to('login_page');
        }

        $bugModel = new BugModel();

        $bugrecord = $bugModel->orderBy('bugs_id','DESC')->findAll();
        return view('reporter',['bugrecords'=>$bugrecord]);


    }
}

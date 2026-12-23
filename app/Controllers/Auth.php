<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BugModel;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        //
    

    }
    // show login page
    public function login_page()
    {
        //
        return view('login');
        
    }
    // show registration page
    public function registration_page()
    {
        //
        return view('register');
        
    }
    // navigate login to register
    public function goToRegister()
    {
        //
        return view('register');
        
    }
    
    // store registration data
    public function store(){
        // sesssion for login
        // if(!session()->get('logged_in')){
        //     return redirect()->to('login_page/');
        // }

    $rules = [
        'users_name' => [
            'rules'  => 'required|alpha_space|min_length[3]|max_length[50]',
            'errors' => [
                'required'    => 'Name is required.',
                'alpha_space' => 'Name can only contain letters and spaces.',
            ]
        ],
         'users_email' => [
            'rules'  => 'required|valid_email|regex_match[/^[a-zA-Z0-9.]+@gmail\.com$/]|is_unique[users.users_email]',
            'errors' => [
                'required'    => 'Email is required.',
                'regex_match' => 'Email must only contain letters, numbers, or dots, and end with @gmail.com.',
                'is_unique'   => 'This email is already registered.',
            ]
        ],
        'users_password' => [
            'rules'  => 'required|min_length[8]|max_length[255]',
            'errors' => [
                'required'    => 'Password is required.',
                'min_length'  => 'Password must be at least 8 characters long.',
                'regex_match' => 'Password must include uppercase, lowercase, a number, and a special character.',
            ]
            // pattern for password
            // |regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/]
        ],
        'users_role' => [
            'rules'  => 'required|in_list[reporter,developer,lead]',
            'errors' => [
                'required' => 'Please select a role.',
                'in_list'  => 'Invalid role selected.',
            ]
        ],
    
    ];

    if (!$this->validate($rules)) {
    return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

        $userModel = new UserModel();

        $data = [
        'users_name' => $this->request->getPost('users_name'),
        'users_email' => $this->request->getPost('users_email'),
        'users_password' => password_hash($this->request->getPost('users_password'), PASSWORD_DEFAULT),
        'users_role' => $this->request->getPost('users_role'),
        ];

        $userModel->insert($data);
        return redirect()->to('registration_page')->with('success','you have registered successfull !!');

        return "data submitted successfully !";

    }


    public function authenticate(){
        $model = new UserModel();

        $users_email = $this->request->getPost('users_email');
        $users_password = $this->request->getPost('users_password');
        $user = $model->where('users_email',$users_email)->first();
        if($user && password_verify($users_password,$user['users_password'])){
            session()->regenerate();
            session()->set([
                'users_id'=>$user['users_id'],
                'users_role'=>$user['users_role'],
                'logged_in'=>true,
            ]);
            if ($user['users_role'] == 'reporter'){
                return redirect()->to('reporter')->with('success','successfully login as a reporter !!');
            }
            if ($user['users_role'] == 'developer'){
                return redirect()->to('developer')->with('success','successfully login as a developer !!');
            }
            if ($user['users_role'] == 'lead'){
                return redirect()->to('lead')->with('success','successfully login as a lead !!');
            }
            
        }else{
            return redirect()->to('login_page/')->with('error','wrong user');
        }

        }

    public function logout(){
        session()->set('logged_in',false);
        return redirect()->to('login_page')->with('success','logout done successfully !!');
        }


    // public function reporter(){
    //     // sesssion for login
    //     if(!session()->get('logged_in')){
    //         return redirect()->to('login_page/');
    //     }
    //     return view('reporter');
    //     }

    public function developer(){
        // sesssion for login
        if (!session()->get('logged_in') || session()->get('users_role') !== 'developer'){
            return redirect()->to('login_page');
        }
        return view('developer');
        }

    public function lead(){
        // sesssion for login
        if (!session()->get('logged_in') || session()->get('users_role') !== 'lead'){
            return redirect()->to('login_page');
        }
        return view('lead');
        }


        // public function add_bug(){
        //     return view('new_bug');
        // }

    
}





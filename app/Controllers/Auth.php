<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BugModel;
use App\Models\UserModel;
use Google\Client as GoogleClient;
use Google\Service\Oauth2 as GoogleOauth2;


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
        // this line is extra for google login validation
        if ($user && !empty($user['users_password']) && password_verify($users_password, $user['users_password'])) {
        // if($user && password_verify($users_password,$user['users_password'])){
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


    private function getGoogleClient()
        {
            $client = new GoogleClient();

            $client->setClientId(env('GOOGLE_CLIENT_ID'));
            $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
            $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));

            $client->addScope('email');
            $client->addScope('profile');

            return $client;
        }

    // Redirects user to Google's login screen
    public function googleLogin()
        {
            $client = $this->getGoogleClient();
            return redirect()->to($client->createAuthUrl());
        }

    // Handles Google's response after user signs in
    public function googleCallback()
    {
        $code = $this->request->getGet('code');

        if (!$code) {
            return redirect()->to('login_page/')->with('error', 'Google login failed or was cancelled.');
        }

        try {
            $client = $this->getGoogleClient();
            $token = $client->fetchAccessTokenWithAuthCode($code);

            if (isset($token['error'])) {
                return redirect()->to('login_page/')->with('error', 'Failed to authenticate with Google.');
            }

            $client->setAccessToken($token['access_token']);
            $googleService = new GoogleOauth2($client);
            $googleUser = $googleService->userinfo->get();

            $email    = $googleUser->email;
            $name     = $googleUser->name;
            $googleId = $googleUser->id;

            $userModel = new UserModel();
            $user = $userModel->where('users_email', $email)->first();

            if ($user) {
                // Existing user: link google_id if not already saved
                if (empty($user['google_id'])) {
                    $userModel->update($user['users_id'], ['google_id' => $googleId]);
                }
            } else {
                // New user: insert into users table with default 'reporter' role
                $newUserData = [
                    'users_name'     => $name,
                    'users_email'    => $email,
                    'google_id'      => $googleId,
                    'users_password' => null,
                    'users_role'     => 'reporter',
                ];
                $userModel->insert($newUserData);
                $user = $userModel->find($userModel->getInsertID());
            }

            // Start the exact same session your authenticate() method uses
            session()->regenerate();
            session()->set([
                'users_id'   => $user['users_id'],
                'users_role' => $user['users_role'],
                'logged_in'  => true,
            ]);

            // Redirect by role
            if ($user['users_role'] === 'reporter') {
                return redirect()->to('reporter')->with('success', 'Successfully logged in as a reporter !!');
            }
            if ($user['users_role'] === 'developer') {
                return redirect()->to('developer')->with('success', 'Successfully logged in as a developer !!');
            }
            if ($user['users_role'] === 'lead') {
                return redirect()->to('lead')->with('success', 'Successfully logged in as a lead !!');
            }

            return redirect()->to('login_page/')->with('error', 'Invalid user role.');

        } catch (\Exception $e) {
            return redirect()->to('login_page/')->with('error', 'Google Sign-In error: ' . $e->getMessage());
        }
    }

        // public function add_bug(){
        //     return view('new_bug');
        // }


    public function resetpassword()
{
    return view('reset_password');
}

public function resetpasswordStore()
{
    if (!session()->get('logged_in')){
            return redirect()->to('login_page');
        }

    if ($this->request->getMethod() !== 'POST') {
        return redirect()->to('resetpassword');
    }

    $rules = [
        'users_password' => [
            'rules'  => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/]',
            'errors' => [
                'required'    => 'New password is required.',
                'min_length'  => 'Password must be at least 8 characters long.',
                'regex_match' => 'Password must include uppercase, lowercase, a number, and a special character.',
            ],
        ],
        'users_confirmpassword' => [
            'rules'  => 'required|matches[users_password]',
            'errors' => [
                'required' => 'Please confirm your new password.',
                'matches'  => 'Passwords do not match.',
            ],
        ],
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $userModel = new UserModel();
    $usersId = session()->get('users_id');

    
    $userModel->update($usersId, [
        'users_password' => password_hash($this->request->getPost('users_password'), PASSWORD_DEFAULT),
    ]);

    return redirect()->to('login_page')->with('success', 'You have updated your password successfully!');
}

    

    
}







<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BugModel;
use CodeIgniter\Database\RawSql;

class DeveloperController extends BaseController
{
    public function index()
    {
        //
    }
    public function developer_data()
    {
        if (!session()->get('logged_in') || session()->get('users_role') !== 'developer') {
            return redirect()->to('login_page');
        }

        $bugModel = new BugModel();

        $bugrecord = $bugModel->orderBy('bugs_id', 'DESC')->findAll();
        return view('developer', ['bugrecords' => $bugrecord]);
    }

    public function developer_edit($bugs_id)
    {
        // session for developer logged in validation
        if (!session()->get('logged_in') || session()->get('users_role') !== 'developer') {
            return redirect()->to('login_page');
        }

        $bugRecord = new BugModel();
        $bug = $bugRecord->find($bugs_id);

        if (!$bug || ($bug['bugs_status'] === 'fixed' && session()->get('users_role') === 'developer')) {
            return redirect()->back()->with('error', 'This bug is already marked as fixed and cannot be edited.');
        }

        if (!$bug || ($bug['bugs_status'] === 'closed' && session()->get('users_role') === 'developer')) {
            return redirect()->back()->with('error', 'This bug is already marked as closed and cannot be edited by developer.');
        }

        return view('developer_edit', ['bug' => $bug]);
    }

    public function developer_update($bugs_id)
    {
        // session for developer logged in validation
        if (!session()->get('logged_in') || session()->get('users_role') !== 'developer') {
            return redirect()->to('login_page');
        }

        $rules = [
        'bugs_status' => 'required|in_list[open,reopen,claimed,fixed,closed]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $bugRecord = new BugModel();
        $bugs_developer_id = session()->get('users_id');
        $bug = [
            'bugs_developer_id' => $bugs_developer_id,
            'bugs_status' => $this->request->getPost('bugs_status'),
            'bugs_updated_at' => new RawSql('CURRENT_TIMESTAMP'),
        ];
        $bug = $bugRecord->update($bugs_id, $bug);
        return redirect()->to('developer')->with('success', 'status updated successfully !!');
        // return "status updated successfully !";
    }
}

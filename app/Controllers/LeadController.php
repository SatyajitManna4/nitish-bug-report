<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BugModel;

class LeadController extends BaseController
{
    public function index()
    {
        //
    }

    public function lead_data()
    {
        // session validation for lead
        if (!session()->get('logged_in') || session()->get('users_role') !== 'lead') {
            return redirect()->to('login_page');
        }

        $bugModel = new BugModel();
        $bugrecord = $bugModel->orderBy('bugs_id', 'DESC')->findAll();

        return view('lead', ['bugrecords' => $bugrecord]);
    }

    public function lead_edit($bugs_id)
    {
        // session validation for lead
        if (!session()->get('logged_in') || session()->get('users_role') !== 'lead') {
            return redirect()->to('login_page');
        }

        $bugRecord = new BugModel();
        $bug = $bugRecord->find($bugs_id);

        if (!$bug || ($bug['bugs_status'] === 'reopen' && session()->get('users_role') === 'lead')) {
            return redirect()->back()->with('error', 'action can be performed by developer only.');
        }

        return view('lead_edit', ['bug' => $bug]);
    }

    public function lead_update($bugs_id)
    {
        if (!session()->get('logged_in') || session()->get('users_role') !== 'lead') {
            return redirect()->to('login_page');
        }

        $bugRecord = new BugModel();

        if (!$bugRecord->find($bugs_id)) {
            return redirect()->back()->with('error', 'Bug record not found.');
        }

        $status = $this->request->getPost('bugs_status');
        $bugs_reason = trim((string) $this->request->getPost('bugs_reason'));

        if ($status === 'reopen' && empty($bugs_reason)) {
            return redirect()->back()->withInput()->with('error', 'Please enter a proper reason to reopen.');
        }

        $data = [
            'bugs_status' => $status,
            'bugs_reason' => ($status === 'reopen') ? $bugs_reason : null,
        ];

        $bugRecord->update($bugs_id, $data);

        return redirect()->to('lead')->with('success', 'Status updated successfully!');
    }
}

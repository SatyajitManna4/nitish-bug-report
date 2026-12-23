<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BugModel;
use CodeIgniter\Database\RawSql;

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

        if (!$bug || ($bug['bugs_status'] === 'claimed' && session()->get('users_role') === 'lead')) {
            return redirect()->back()->with('error', 'action can be performed by developer only.');
        }

        if (!$bug || ($bug['bugs_status'] === 'open' && session()->get('users_role') === 'lead')) {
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
    $bug = $bugRecord->find($bugs_id);

    if (!$bug) {
        return redirect()->back()->with('error', 'Bug record not found.');
    }

    $status = $this->request->getPost('bugs_status');

    // If 'reopen' is selected, go to reopen_reason.php view
    if ($status === 'reopen') {
        return redirect()->to('lead/reopen/' . $bugs_id);
    }

    // Validate status (leads should only be able to set 'closed' here)
    $rules = [
        'bugs_status' => 'required|in_list[closed]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }
    $bugs_lead_id = session()->get('users_id');
    $data = [
        'bugs_status' => $status,
        'bugs_reason' => null,
        'bugs_lead_id' => $bugs_lead_id,
    ];

    // Update directly (e.g. 'closed')
    $bugRecord->update($bugs_id, $data);

    return redirect()->to('lead')->with('success', 'Status updated successfully!');
}

    // Displays reopen_reason.php
    public function reopen_form($bugs_id)
    {
        if (!session()->get('logged_in') || session()->get('users_role') !== 'lead') {
            return redirect()->to('login_page');
        }

        $bugRecord = new BugModel();
        $bug = $bugRecord->find($bugs_id);

        if (!$bug) {
            return redirect()->to('lead')->with('error', 'Bug record not found.');
        }

        return view('reopen_reason', ['bug' => $bug]);
    }

    // Saves the reopen status and reason from reopen_reason.php
    public function reopen_submit($bugs_id)
    {
        if (!session()->get('logged_in') || session()->get('users_role') !== 'lead') {
            return redirect()->to('login_page');
        }

        $bugs_reason = trim((string) $this->request->getPost('bugs_reason'));

        if (empty($bugs_reason)) {
            return redirect()->back()->with('error', 'Please enter a proper reason to reopen.');
        }

        $bugRecord = new BugModel();
        $bugRecord->update($bugs_id, [
            'bugs_status' => 'reopen',
            'bugs_reason' => $bugs_reason,
            'bugs_updated_at' => new RawSql('CURRENT_TIMESTAMP'),
        ]);

        return redirect()->to('lead')->with('success', 'Bug reopened successfully!');
    }
}

<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ContactModel;

class Contacts extends BaseController
{
    public function index()
    {
        $model = new ContactModel();
        $data['contacts'] = $model->findAll();

        return view('contacts/index', $data);
    }

    public function create()
    {
        $model = new ContactModel();

        $data = [
            'name' => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
        ];

        $model->insert($data);
        $contact = $model->find($model->getInsertID());

        return view('contacts/_rows', ['contacts' => [$contact]]);
    }

    public function search()
    {
        $model = new ContactModel();
        $search = $this->request->getPost('search');

        if ($search) {
            $contacts = $model->like('name', $search)
                             ->orLike('phone', $search)
                             ->orLike('email', $search)
                             ->findAll();
        } else {
            $contacts = $model->findAll();
        }

        return view('contacts/_rows', ['contacts' => $contacts]);
    }

    public function delete($id)
    {
        $model = new ContactModel();
        $model->delete($id);

        return '';
    }
}

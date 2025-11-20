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

        if (empty($data['name']) || empty($data['phone']) || empty($data['email'])) {
            return '';
        }

        $model->insert($data);

        $contacts = $model->findAll();
        return view('contacts/_rows', ['contacts' => $contacts]);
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

    public function export()
    {
        $model = new ContactModel();
        $contacts = $model->findAll();

        $filename = 'contacts_' . date('Y-m-d') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        fputcsv($output, ['Name', 'Phone', 'Email']);

        foreach ($contacts as $contact) {
            fputcsv($output, [
                $contact['name'],
                $contact['phone'],
                $contact['email']
            ]);
        }

        fclose($output);
        exit;
    }

    public function import()
    {
        $model = new ContactModel();
        $file = $this->request->getFile('csv_file');

        if ($file && $file->isValid() && $file->getExtension() === 'csv') {
            $csvData = array_map('str_getcsv', file($file->getTempName()));

            array_shift($csvData);

            foreach ($csvData as $row) {
                if (count($row) >= 3) {
                    $model->insert([
                        'name' => $row[0],
                        'phone' => $row[1],
                        'email' => $row[2]
                    ]);
                }
            }
        }

        $contacts = $model->findAll();
        return view('contacts/_rows', ['contacts' => $contacts]);
    }
}

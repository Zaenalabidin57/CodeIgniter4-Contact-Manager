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
            return $this->setFlashMessage('Please fill in all fields', 'danger');
        }

        $existingContact = $model->where('phone', $data['phone'])->first();
        if ($existingContact) {
            return $this->setFlashMessage('A contact with this phone number already exists!', 'warning');
        }

        $model->insert($data);

        $contacts = $model->findAll();
        $response = view('contacts/_rows', ['contacts' => $contacts]);
        $response .= $this->setFlashMessage('Contact added successfully!', 'success');
        $response .= '<script>htmx.process(document.body);</script>';

        return $response;
    }

    public function delete($id)
    {
        $model = new ContactModel();
        $model->delete($id);

        // Return only flash message for delete, let the row disappear
        return $this->setFlashMessage('Contact deleted successfully!', 'info');
    }

    public function edit($id)
    {
        $model = new ContactModel();
        $contact = $model->find($id);

        if (!$contact) {
            return $this->setFlashMessage('Contact not found!', 'danger');
        }

        $response = view('contacts/_edit_form', ['contact' => $contact]);
        $response .= '<script>htmx.process(document.querySelector("#edit-contact-modal-body"));</script>';

        return $response;
    }

    public function update()
    {
        $model = new ContactModel();

        $id = $this->request->getPost('id');
        $data = [
            'name' => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
        ];

        // Debug: Log the data being updated
        log_message('debug', 'Updating contact ID: ' . $id);
        log_message('debug', 'Update data: ' . json_encode($data));

        if (empty($data['name']) || empty($data['phone']) || empty($data['email'])) {
            return $this->setFlashMessage('Please fill in all fields', 'danger');
        }

        $existingContact = $model->where('phone', $data['phone'])
                              ->where('id !=', $id)
                              ->first();
        if ($existingContact) {
            return $this->setFlashMessage('A contact with this phone number already exists!', 'warning');
        }

        $result = $model->update($id, $data);

        log_message('debug', 'Update result: ' . ($result ? 'success' : 'failed'));

        if (!$result) {
            return $this->setFlashMessage('Failed to update contact!', 'danger');
        }

        $contacts = $model->findAll();
        $response = view('contacts/_rows', ['contacts' => $contacts]);
        $response .= $this->setFlashMessage('Contact updated successfully!', 'success');
        $response .= '<script>htmx.process(document.body);</script>';

        return $response;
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

        $response = view('contacts/_rows', ['contacts' => $contacts]);
        $response .= '<script>htmx.process(document.body);</script>';

        return $response;
    }

    private function setFlashMessage($message, $type = 'success')
    {
        $alert = '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert" hx-swap-oob="true" id="flash-messages">';
        $alert .= $message;
        $alert .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        $alert .= '</div>';

        return $alert;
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

        // Check file size first (max 2GB)
        $maxSize = 2 * 1024 * 1024 * 1024; // 2GB in bytes
        if ($file && $file->getSize() > $maxSize) {
            $sizeInMB = round($file->getSize() / (1024 * 1024), 2);
            $maxSizeInMB = round($maxSize / (1024 * 1024), 2);
            return $this->setFlashMessage("File too large! Your file is {$sizeInMB}MB. Maximum size is {$maxSizeInMB}MB.", 'danger');
        }

        // Debug logging
        log_message('debug', 'File upload info: ' . json_encode([
            'file_exists' => $file !== null,
            'is_valid' => $file ? $file->isValid() : 'no file',
            'extension' => $file ? $file->getExtension() : 'no file',
            'error' => $file ? $file->getError() : 'no file',
            'size' => $file ? $file->getSize() : 'no file',
            'max_size' => $maxSize
        ]));

        if ($file && $file->isValid() && $file->getExtension() === 'csv') {
            $csvPath = $file->getTempName();

            // Handle large files by reading in chunks
            $handle = fopen($csvPath, 'r');
            if ($handle === FALSE) {
                return $this->setFlashMessage('Failed to open CSV file!', 'danger');
            }

            $header = fgetcsv($handle); // Skip header row
            $importedCount = 0;
            $batchSize = 50; // Smaller batches for large files
            $batch = [];
            $lineNumber = 1;

            // Progress tracking for large files
            $totalLines = 0;
            while (($row = fgetcsv($handle)) !== FALSE) {
                $totalLines++;
            }
            rewind($handle);
            $header = fgetcsv($handle); // Skip header again

            while (($row = fgetcsv($handle)) !== FALSE) {
                $lineNumber++;

                if (count($row) >= 3 && !empty(trim($row[0]))) {
                    $batch[] = [
                        'name' => trim($row[0]),
                        'phone' => trim($row[1]),
                        'email' => trim($row[2])
                    ];

                    if (count($batch) >= $batchSize) {
                        $model->insertBatch($batch);
                        $importedCount += count($batch);
                        $batch = [];

                        // Log progress for very large files
                        if ($lineNumber % 1000 === 0) {
                            $progress = round(($lineNumber / $totalLines) * 100, 1);
                            log_message('info', "Import progress: {$progress}% ({$lineNumber}/{$totalLines} lines)");
                        }
                    }
                }
            }

            // Insert remaining records
            if (!empty($batch)) {
                $model->insertBatch($batch);
                $importedCount += count($batch);
            }

            fclose($handle);

            $message = $importedCount > 0
                ? "Successfully imported {$importedCount} contacts!"
                : "No valid contacts found in CSV file.";

            $response = $this->setFlashMessage($message, $importedCount > 0 ? 'success' : 'warning');
        } else {
            $error = $file ? $file->getErrorString() : 'No file uploaded';
            log_message('error', 'CSV upload error: ' . $error);
            $response = $this->setFlashMessage('Upload error: ' . $error, 'danger');
        }

        $contacts = $model->findAll();
        $response .= view('contacts/_rows', ['contacts' => $contacts]);
        $response .= '<script>htmx.process(document.body);</script>';

        return $response;
    }
}

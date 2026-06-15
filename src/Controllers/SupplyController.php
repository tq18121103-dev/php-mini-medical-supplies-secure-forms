<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Response;

class SupplyController
{
    public function index(): void
    {
        $supplies = $this->getSupplies();

        Response::view('supplies/index', [
            'title' => 'Medical Supplies List',
            'supplies' => $supplies,
            'success' => flash_get('success'),
            'error' => flash_get('error'),
        ]);
    }

    public function create(): void
    {
        Response::view('supplies/create', [
            'title' => 'Create Medical Supply',
            'errors' => flash_get('errors', []),
            'old' => flash_get('old', []),
        ]);
    }

    public function store(): void
    {
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'group' => trim($_POST['group'] ?? ''),
            'supplier' => trim($_POST['supplier'] ?? ''),
            'supplier_email' => trim($_POST['supplier_email'] ?? ''),
            'supplier_phone' => trim($_POST['supplier_phone'] ?? ''),
            'price' => trim($_POST['price'] ?? ''),
            'quantity' => trim($_POST['quantity'] ?? ''),
        ];

        $honeypot = trim($_POST['website'] ?? '');
        if ($honeypot !== '') {

            flash_set(
                'error',
                'Spam protection triggered.'
            );
        
            Response::redirect('/supplies');
        }
        $errors = $this->validate($data);

        if (!empty($errors)) {
            flash_set('errors', $errors);
            flash_set('old', $data);

            Response::redirect('/supplies/create');
        }
        $lastSubmitAt = $_SESSION['last_submit_at'] ?? 0;
        
        if ((time() - $lastSubmitAt) < 15) {
            flash_set(
                'error',
                'Please wait 15 seconds before submitting again.'
            );
            
            Response::redirect('/supplies');
        }
        
        $_SESSION['last_submit_at'] = time();

        $this->saveSupply($data);

        flash_set('success', 'Supply created successfully. PRG redirected to GET /supplies.');

        Response::redirect('/supplies');
    }

    private function validate(array $data): array
    {
        $errors = [];

        if ($data['name'] === '') {
            $errors['name'] = 'Supply name is required.';
        } elseif (mb_strlen($data['name']) < 2) {
            $errors['name'] = 'Supply name must be at least 2 characters.';
        }

        if ($data['group'] === '') {
            $errors['group'] = 'Group is required.';
        }

        if ($data['supplier'] === '') {
            $errors['supplier'] = 'Supplier is required.';
        }

        if ($data['supplier_email'] === '') {
            $errors['supplier_email'] = 'Supplier email is required.';
        } elseif (!filter_var($data['supplier_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['supplier_email'] = 'Supplier email is not valid.';
        }
        
        if ($data['supplier_phone'] === '') {
            $errors['supplier_phone'] = 'Supplier phone is required.';
        } elseif (!preg_match('/^[0-9+\-\s]{9,15}$/', $data['supplier_phone'])) {
            $errors['supplier_phone'] = 'Supplier phone must be 9-15 characters and contain only numbers, spaces, + or -.';
        }

        if ($data['price'] === '' || !is_numeric($data['price']) || (float) $data['price'] <= 0) {
            $errors['price'] = 'Price must be greater than 0.';
        }

        if ($data['quantity'] === '' || !ctype_digit($data['quantity'])) {
            $errors['quantity'] = 'Quantity must be a valid number.';
        } elseif ((int) $data['quantity'] < 0) {
            $errors['quantity'] = 'Quantity must be 0 or greater.';
        }

        $allowedGroups = [
            'Protection',
            'Diagnostic',
            'Treatment',
            'Emergency',
        ];
        
        if (!in_array($data['group'], $allowedGroups, true)) {
            $errors['group'] = 'Invalid group selected.';
        }

        return $errors;
    }

    private function getSupplies(): array
    {
        $file = $this->storageFile();

        if (!file_exists($file)) {
            return [];
        }

        $json = file_get_contents($file);

        return json_decode($json, true) ?: [];
    }

    private function saveSupply(array $data): void
    {
        $supplies = $this->getSupplies();

        $supplies[] = [
            'code' => 'MS' . str_pad((string) (count($supplies) + 1), 3, '0', STR_PAD_LEFT),
            'name' => $data['name'],
            'group' => $data['group'],
            'supplier' => $data['supplier'],
            'supplier_email' => $data['supplier_email'],
            'supplier_phone' => $data['supplier_phone'],
            'price' => (int) $data['price'],
            'quantity' => (int) $data['quantity'],
            'created_at' => date('Y-m-d H:i:s'),
        ];

        file_put_contents(
            $this->storageFile(),
            json_encode($supplies, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    private function storageFile(): string
    {
        return dirname(__DIR__, 2) . '/storage/supplies.json';
    }
}
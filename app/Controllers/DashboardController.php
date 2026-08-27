<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\Service;

class DashboardController
{
    public function index(): void
    {
        require_authentication();
        $filters = $this->readFilters();

        $serviceModel = new Service();
        $userId = (int) Auth::id();
        View::render('dashboard/index', [
            'title' => 'Dashboard',
            'filters' => $filters,
            'services' => $serviceModel->filtered($filters),
            'recentServices' => $serviceModel->recentByUser($userId),
            'pendingServices' => $serviceModel->pendingByUser($userId),
            'totalServices' => $serviceModel->totalByUser($userId),
            'today' => new \DateTimeImmutable(),
        ]);
    }

    private function readFilters(): array
    {
        $status = (string) ($_GET['status'] ?? '');

        if (!in_array($status, ['pending', 'finished'], true)) {
            $status = '';
        }

        return [
            'description' => trim((string) ($_GET['description'] ?? '')),
            'user' => trim((string) ($_GET['user'] ?? '')),
            'status' => $status,
            'start_date' => $this->validDate((string) ($_GET['start_date'] ?? '')),
            'end_date' => $this->validDate((string) ($_GET['end_date'] ?? '')),
        ];
    }

    private function validDate(string $date): string
    {
        if ($date === '') {
            return '';
        }
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if ($parsed && $parsed->format('Y-m-d') === $date) {
            return $date;
        }

        return '';
    }
}

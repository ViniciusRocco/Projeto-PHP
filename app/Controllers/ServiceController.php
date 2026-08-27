<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\View;
use App\Models\Service;
use App\Services\Mailer;

class ServiceController
{
    public function create(): void
    {
        require_authentication();
        View::render('services/form', ['title' => 'Cadastrar serviço', 'service' => null]);
    }

    public function store(): void
    {
        require_authentication();
        Csrf::validateRequest();
        [$description, $price, $errors] = $this->validatedInput();

        if ($errors) {
            $this->flashErrors($errors);
            
            Flash::add('error', 'O serviço não foi cadastrado.');
            redirect('dashboard');
        }

        (new Service())->create($description, $price, (int) Auth::id());
        Flash::add('success', 'Serviço cadastrado com status pendente.');
        redirect('dashboard');
    }

    public function edit(): void
    {
        require_authentication();
        $service = (new Service())->find($this->requestedId());

        if (!$service) {
            Flash::add('error', 'Serviço não encontrado.');
            redirect('dashboard');
        }

        if ($service['finished_at'] !== null) {
            Flash::add('error', 'Um serviço finalizado não pode ser alterado.');
            redirect('dashboard');
        }

        View::render('services/form', ['title' => 'Alterar serviço', 'service' => $service]);
    }

    public function update(): void
    {
        require_authentication();
        Csrf::validateRequest();
        $id = $this->requestedId();
        [$description, $price, $errors] = $this->validatedInput();

        if ($errors) {
            $this->flashErrors($errors);
            redirect('services/edit', ['id' => $id]);
        }

        if ((new Service())->update($id, $description, $price)) {
            Flash::add('success', 'Serviço alterado com sucesso.');

        } else {
            Flash::add('error', 'O serviço não foi alterado. Ele pode já estar finalizado.');
        }

        redirect('dashboard');
    }

    public function delete(): void
    {
        require_authentication();
        Csrf::validateRequest();

        if ((new Service())->delete($this->requestedId())) {

            Flash::add('success', 'Serviço excluído com sucesso.');
        } else {

            Flash::add('error', 'Serviço não encontrado.');
        }

        redirect('dashboard');
    }

    public function finish(): void
    {
        require_authentication();
        Csrf::validateRequest();
        $service = (new Service())->finish($this->requestedId());

        if (!$service) {
            Flash::add('error', 'O serviço não existe ou já foi finalizado.');
            redirect('dashboard');
        }

        $emailSent = (new Mailer())->sendServiceFinished($service);
        $message = 'Serviço finalizado e comissão calculada.';
        $message .= $emailSent
            ? ' O e-mail foi enviado.'
            : ' O e-mail foi registrado em storage/logs/mail.log para ambiente local.';
        Flash::add('success', $message);
        redirect('dashboard');
    }

    private function requestedId(): int
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {

            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        }

        if (!$id) {

            return 0;

        }

        return (int) $id;
    }

    private function validatedInput(): array
    {
        $description = trim((string) ($_POST['description'] ?? ''));
        $price = $this->parseMoney((string) ($_POST['price'] ?? ''));
        $errors = [];

        if (mb_strlen($description) < 3 || mb_strlen($description) > 255) {

            $errors[] = 'Informe uma descrição entre 3 e 255 caracteres.';
        }

        if ($price === null || $price <= 0 || $price > 999999999.99) {

            $errors[] = 'Informe um valor válido e maior que zero.';
        }

        if ($price === null) {

            $price = 0.0;
        }

        return [$description, $price, $errors];
    }

    private function parseMoney(string $value): ?float
    {
        $normalized = preg_replace('/[^0-9,.-]/', '', trim($value));

        if ($normalized === null || $normalized === '') {

            return null;
        }
       
        if (str_contains($normalized, ',')) {
            $normalized = str_replace('.', '', $normalized);
            $normalized = str_replace(',', '.', $normalized);
        }
        
        if (!is_numeric($normalized)) {
            return null;
        }

        return round((float) $normalized, 2);
    }

    private function flashErrors(array $errors): void
    {
        foreach ($errors as $error) {
            Flash::add('error', $error);
        }
    }
}

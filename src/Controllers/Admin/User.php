<?php

namespace App\Controllers\admin;

use App\Core\App;
use App\Core\BaseController;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\DTO\CreateUserDTO;
use App\DTO\ShowUserWithRoleDTO;
use App\DTO\UpdateUserDTO;
use App\Models\Role;
use App\Models\User as ModelsUser;
use Exception;

class User extends BaseController
{
    public function index()
    {
        $view = new View($this->route);

        $users = ModelsUser::fetchAllUsersWithRole();
        $data = array_map(fn($item) => ShowUserWithRoleDTO::fromArray($item), $users);

        $markup = $view->render(['name' => 'Admin User index', 'data' => $data]);

        return new Response($markup);
    }

    public function create(Request $request): Response
    {
        $view = new View($this->route);
        $roles = new Role();

        $viewData = ['roles' => $roles::findAll()];

        if ($request->isPost()) {
            $requestData = $request->getRequestBody();

            if (ModelsUser::findOne(['username' => $requestData['username']])) {
                throw new Exception('User name exists');
            }

            if ($requestData['password'] !== $requestData['passwordConfirm']) {
                throw new Exception('Passwords does not match');
            }

            $user = CreateUserDTO::fromArray($requestData);

            if (ModelsUser::save((array)$user)) {
                App::$app->session->setFlash('success', 'User created successfully');
                App::$app->response->redirect('/admin/user/index');
            }
        }

        $markup = $view->render($viewData);

        return new Response($markup);
    }

    public function update(Request $request): Response
    {
        $view = new View($this->route);
        $roles = new Role();

        $viewData = ['roles' => $roles::findAll()];

        $found = ModelsUser::findOne(['id' => $this->route['id']]);

        if (!$found) {
            throw new Exception('User not found');
        }

        $viewData['user'] = $found;

        if ($request->isPost()) {
            $requestData = $request->getRequestBody();

            $update_user = UpdateUserDTO::fromArray($requestData);

            $viewData['formdata'] = $update_user;

            if (ModelsUser::update((array)$update_user)) {
                App::$app->session->setFlash('success', 'User updated successfully');
                App::$app->response->redirect('/admin/user/index');
            }
        }

        $markup = $view->render($viewData);

        return new Response($markup);
    }

    public function changePassword(Request $request): Response
    {
        if ($request->isPost()) {
            $requestData = $request->getRequestBody();

            if (isset($requestData['password']) and ($requestData['password'] !== $requestData['passwordConfirm'])) {
                throw new Exception('Passwords does not match');
            }

            if (($requestData['password'] === $requestData['passwordConfirm'])) {
                $requestData['password_hash'] = password_hash($requestData['password'], PASSWORD_DEFAULT);
            }
        }
        return new Response('Change password');
    }

    public function delete(Request $request): Response
    {
        $view = new View($this->route);

        $found = ModelsUser::fetchUserWithRole($this->route['id']);

        if (!$found) {
            throw new Exception('User not found');
        }

        $viewData['user'] = ShowUserWithRoleDTO::fromArray($found);

        if ($request->isPost()) {
            $requestData = $request->getRequestBody();

            throw new Exception('Test exception');

            if (ModelsUser::delete($requestData['id'])) {
                App::$app->session->setFlash('success', 'User deleted successfully');
                App::$app->response->redirect('/admin/user/index');
            }
        }

        $markup = $view->render($viewData);

        return new Response($markup);
    }
}

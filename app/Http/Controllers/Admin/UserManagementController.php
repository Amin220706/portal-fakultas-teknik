<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends CrudController
{
    protected string $model = User::class;

    protected string $requestClass = UserRequest::class;

    protected string $title = 'Manajemen Pengguna';

    protected string $subtitle = 'Kelola akun admin dan editor.';

    protected string $icon = 'group';

    protected string $routeName = 'admin.users';

    /** @var list<string> */
    protected array $booleanFields = [];

    /** @var list<string> */
    protected array $searchColumns = ['name', 'email', 'role'];

    /** @var list<array<string, mixed>> */
    protected array $columns = [
        ['label' => 'Nama', 'value' => 'name'],
        ['label' => 'Email', 'value' => 'email'],
        ['label' => 'Peran', 'value' => 'role', 'type' => 'chip'],
        ['label' => 'Dibuat', 'value' => 'created_at', 'type' => 'date'],
    ];

    /** @var list<array<string, mixed>> */
    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
        [
            'name' => 'role',
            'label' => 'Peran',
            'type' => 'select',
            'required' => true,
            'options' => [
                User::ROLE_ADMIN => 'Admin',
                User::ROLE_EDITOR => 'Editor',
            ],
        ],
        ['name' => 'password', 'label' => 'Kata Sandi', 'type' => 'password', 'help' => 'Minimal 8 karakter. Kosongkan saat mengubah jika tidak diganti.'],
        ['name' => 'password_confirmation', 'label' => 'Konfirmasi Kata Sandi', 'type' => 'password'],
    ];

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function prepareAttributes(Request $request, array $data, ?Model $record = null): array
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }

        unset($data['password_confirmation']);

        return parent::prepareAttributes($request, $data, $record);
    }

    public function destroy(string $record): RedirectResponse
    {
        $model = $this->findRecord($record);

        if ($model->getKey() === Auth::id()) {
            return redirect()->route($this->routeName.'.index')
                ->withErrors(['email' => 'Akun yang sedang digunakan tidak dapat dihapus.']);
        }

        return parent::destroy($record);
    }
}

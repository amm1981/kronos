<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesManager extends Component
{
    use WithPagination;

    public $name, $role_id;
    public $selectedPermissions = [];
    public $isModalOpen = false;
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function getPermissionGroupsProperty()
    {
        $permissions = Permission::orderBy('name')->get();
        $groups = [];

        foreach ($permissions as $perm) {
            // Extract group name from permission: "ver sedes" -> "Sedes"
            $parts = explode(' ', $perm->name, 2);
            $group = ucfirst($parts[1] ?? $parts[0]);
            $groups[$group][] = $perm;
        }

        return $groups;
    }

    public function render()
    {
        $roles = Role::withCount('permissions')
            ->where('name', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.roles-manager', [
            'roles' => $roles,
            'permissionGroups' => $this->permissionGroups,
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetValidation();
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->role_id = null;
        $this->name = '';
        $this->selectedPermissions = [];
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
        ]);

        $role = Role::updateOrCreate(
            ['id' => $this->role_id],
            ['name' => $this->name, 'guard_name' => 'web']
        );

        $permissionNames = Permission::whereIn('id', $this->selectedPermissions)->pluck('name')->toArray();
        $role->syncPermissions($permissionNames);

        session()->flash('message', $this->role_id ? 'Rol actualizado exitosamente.' : 'Rol creado exitosamente.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $this->role_id = $role->id;
        $this->name = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('id')->toArray();

        $this->openModal();
    }

    public function delete($id)
    {
        $role = Role::findOrFail($id);

        if ($role->users()->count() > 0) {
            session()->flash('error', 'No se puede eliminar el rol porque tiene usuarios asignados.');
            return;
        }

        $role->delete();
        session()->flash('message', 'Rol eliminado exitosamente.');
    }

    public function toggleAllGroup($groupPermissionIds)
    {
        $ids = is_array($groupPermissionIds) ? $groupPermissionIds : json_decode($groupPermissionIds, true);
        $allSelected = count(array_intersect($ids, $this->selectedPermissions)) === count($ids);

        if ($allSelected) {
            $this->selectedPermissions = array_values(array_diff($this->selectedPermissions, $ids));
        } else {
            $this->selectedPermissions = array_values(array_unique(array_merge($this->selectedPermissions, $ids)));
        }
    }
}

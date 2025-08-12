<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class RoleController extends Controller
{
  
    public function index()
    {
        $roles = Role::with('permissions')->get();
    
        return response()->json([
            'message' => 'Perfis e permissões listados com sucesso',
            'roles' => $roles,
        ]);
    }
    
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:30|unique:roles,name',
                'permissions' => 'required|array',
                'permissions.*' => 'exists:permissions,id'
            ]);
    
            $role = Role::create([
                'name' => $validated['name'],
                'guard_name' => 'web',
            ]);
    
            $role->syncPermissions($validated['permissions']);
    
            return response()->json([
                'success' => true,
                'message' => 'Perfil cadastrado com sucesso',
                'data' => [
                    'role' => $role,
                    'permissions' => $role->permissions
                ]
            ], 201);
    
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao cadastrar perfil',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|unique:roles,name,' . $role->id,
                'permissions' => 'required|array',
                'permissions.*' => 'exists:permissions,id',
            ]);
    
            
            
    
            $role->update([
                'name' => $validatedData['name'],
                'guard_name' => 'web',
            ]);
    
            $permissions = Permission::whereIn('id', $validatedData['permissions'])->get();
            $role->syncPermissions($permissions);
    
            return response()->json([
                'message' => 'Perfil Atualizado com Sucesso',
                'Permissoes do Usuario' => $permissions,
            ]);
    
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao atualizar usuario',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    
public function destroy($id)
{
    $role = Role::findOrFail($id);
    $role->delete();

    return response()->json(['message' => 'Perfil deletado com sucesso!']);
}
    
    
}

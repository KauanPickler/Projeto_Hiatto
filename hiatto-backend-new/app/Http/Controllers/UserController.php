<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index()
    {
        $user = User::all();
        return response()->json([
            'message' => 'Usuario Listados com Sucesso',
            'Users' => $user,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:191',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:6',
                'profile' => 'required|string|exists:roles,name'
            ]);
    
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
                'perfil' => $validated['profile'],
            ]);
    
            $user->assignRole($validated['profile']);
    
            return response()->json([
                'message' => 'Usuário cadastrado com sucesso',
                'user' => $user->load('roles'),
            ], 201);
    
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao cadastrar usuário',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if ($user || Hash::check($user->password, $request->password)) {
            $token = $user->createToken('token-user')->plainTextToken;

            return response()->json([
                'message' => 'Usuario Logado com Sucesso',
                'Dados do Usuario' => $user,
                'token' => $token,
            ]);
        }
    }

    public function update(Request $request, $id)
{
    Log::debug('Dados recebidos no update:', $request->all());
    
    try {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:6|max:191',
            'profile' => 'required|string|exists:roles,name'
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = bcrypt($validated['password']);
        }

        $user->update($updateData);

        $role = Role::where('name', $validated['profile'])->firstOrFail();
        
        $user->syncRoles([$role->name]);

        return response()->json([
            'message' => 'Usuário atualizado com sucesso',
            'user' => $user->load('roles'),
        ], 200);

    } catch (\Exception $e) {
        Log::error('Erro ao atualizar usuário: '.$e->getMessage());
        return response()->json([
            'message' => 'Erro ao atualizar usuário',
            'error' => $e->getMessage(),
        ], 500);
    }
}
    public function grantPermission(Request $request, User $user)
    {
        try {
            $permissions = [
                1 => 'Usuarios',
                2 => 'Produtos',
                3 => 'Movimentacoes',
                4 => 'Pedidos',
                5 => 'Perfis_de_Usuario',
            ];
            foreach ($request->permission as $permi) {
                $permissionSelection = $permissions[$permi];
                $user->givePermissionTo(Permission::findByName($permissionSelection, 'api'));
            }

            return response()->json([
                'message' => 'Permissão concedida com sucesso',
                'Dados do Usuario' => $user,
                'Permissão' => $user->getAllPermissions(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao conceder permissão',
                'error' => $e->getMessage(),
            ]);
        }

    }

    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'Usuário não encontrado.'], 404);
        }

        try {
            $user->delete();
            return response()->json(['message' => 'Usuário deletado com sucesso.'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao deletar usuário.'], 500);
        }
    }

    public function logout(User $user)
    {
        $user->tokens()->delete();

        return response()->json([
            'message' => 'Usuario deslogado com sucesso',
            'Dados do Usuario' => $user,
        ]);
    }
}

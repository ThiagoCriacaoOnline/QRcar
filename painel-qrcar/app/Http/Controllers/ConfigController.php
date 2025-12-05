<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Role;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PDOException;

class ConfigController extends Controller
{
    public function exibirPerfis()
    {
        $roles = Role::with('permissions')->get();
        return view("pages.config.profiles")->with("roles", $roles);
    }


    public function perfilCreateForm()
    {
        $permissions = Permission::all();
        return view("pages.config.create-profile")->with("permissions", $permissions);
    }

    public function perfilCreate(Request $request)
    {
        $validator = $this->validateRole($request);

        if ($validator->fails()) {
            return redirect()->back()
                            ->withErrors($validator)
                            ->withInput();
        }

        try {
            $this->saveRole($request); 

            return redirect()->route('perfis.index')
                ->with('success', 'Perfil criado com sucesso!');
        } catch (PDOException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['db_error' => $e->getMessage()]);
        }
    }

    public function perfilUpdateForm($id)
    {
        if ($id == "1") {
            return redirect()->route("config")->with("error", "Não é permitido realizar alterações no administrador");
        }

        $role = Role::find($id);
        $permissions = Permission::all(); 
        
        return view('pages.config.edit-profile', compact('role', 'permissions'));
    }

    public function perfilUpdate(Request $request)
    {
        $id = $request->input("id");
        if (isset($id) && $id == "1") {
            return redirect()->route("config")->with("error", "Não é permitido realizar alterações no administrador");
        }

        $validator = $this->validateRole($request);

        if ($validator->fails()) {
            return redirect()->back()
                            ->withErrors($validator)
                            ->withInput();
        }

        try {
            $role = Role::find($request->input('id'));
            $role->status = $request->input('status') == "on" ? true : false;
            $this->saveRole($request, $role); 

            return redirect()->route('perfis.index')
                ->with('success', 'Perfil editado com sucesso!');
        } catch (PDOException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['db_error' => $e->getMessage()]);
        }
    }


    public function perfilDestroy($id)
    {
        try {
            $role = Role::findOrFail($id);
            $name = $role->name;
            $role->delete();

            return redirect()->route('perfis.index')->with('success', "Perfil {$name} excluído com sucesso!");
        } catch (ModelNotFoundException $e) {
            return redirect()->route('perfis.index')->with('error', 'Perfil não encontrado.');
        } catch (Exception $e) {
            return redirect()->route('perfis.index')->with('error', 'Erro ao tentar excluir o perfil: ' . $e->getMessage());
        }
    }

    public function exibirUsuarios()
    {

    }



    private function validateRole(Request $request)
    {
        return Validator::make($request->all(), [
            "name" => "required|min:3",
            "description" => "required|min:10|max:255",
            "permissions" => "array|required|min:1"
        ], [
            "name.required" => "O campo Nome é obrigatório.",
            "name.min" => "O Nome deve ter pelo menos 3 caracteres.",
            
            "description.required" => "O campo Descrição é obrigatório.",
            "description.min" => "A Descrição deve ter pelo menos 10 caracteres.",
            "description.max" => "A Descrição não pode ultrapassar 255 caracteres.",
            
            "permissions.required" => "Selecione pelo menos uma permissão.",
            "permissions.min" => "Selecione pelo menos uma permissão."
        ]);
    }

    private function saveRole(Request $request, $role = null)
    {
        try {
            DB::beginTransaction();

            if (!$role) {
                $role = new Role(); 
            }

            $role->name = $request->input("name");
            $role->description = $request->input("description");
            $role->save();

            $permissions = $request->input("permissions");
            $role->permissions()->sync($permissions);

            DB::commit();

            return $role;
        } catch (PDOException $e) {
            DB::rollBack();
            throw new PDOException("Erro ao salvar perfil. Tente novamente mais tarde. {$e}");
        }
    }
}

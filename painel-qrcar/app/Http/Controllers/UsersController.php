<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UsersController extends Controller
{
     public function index()
    {
        $users = User::with('role')->get();
        return view('pages.users.index')
                    ->with("users", $users);
    }

    public function createForm()
    {
        $roles = Role::where('status', true)->get();
        return view("pages.users.create")->with("roles", $roles);
    }

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name" => "required|min:3|max:100|regex:/\w+\s\w+/",
            "email" => "required|email",
            "role" => "required",
            "password" => ['required', 'min:6', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/\d/'],
            "confirm-password" => ['required', 'same:password'],
        ], [
            'required' => "O campo :attribute precisa esta preenchido", 
            'email' => "O campo :attribute precisa ser um email válido", 
            'min' => "O campo :attribute precisa ter no mínimo :min caracteres", 
            'max' => "O campo :attribute precisa ter no mínimo :max caracteres", 
            'password.required' => 'A senha é obrigatória.',
            'password.min' => 'A senha deve ter pelo menos 6 caracteres.',
            'password.regex' => 'A senha deve conter pelo menos uma letra maiúscula, uma letra minúscula e um número.',
            'confirm-password.required' => 'A confirmação de senha é obrigatória.',
            'confirm-password.same' => 'As senhas não coincidem.',
            'name.regex' => 'O campo nome precisa ser seu nome completo.'
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try{
            $user = new User();
            $user->name = $request->input("name");
            $user->email = $request->input("email");
            $user->role_id = $request->input("role");
            $user->status = 1;
            $user->password = Hash::make($request->input("password"));
            $user->save();
        } catch (QueryException $e) {
            if ($e->errorInfo[1] == 1062) { // Código de erro para duplicação no MySQL
                return redirect()->back()->with("error", "O email informado já está em uso. Por favor, escolha outro email.")->withInput();
            }
            
            return redirect()->back()->with("error", "Erro ao salvar usuário no banco de dados: " . $e->getMessage())->withInput();
        }

        return redirect()->route("users")->with("success", "Sucesso ao salvar usuário");
    }

    public function updateForm($id)
    {
        $user = User::with('role')->findOrFail($id);
        $roles = Role::where("status", "=", true)->get();
        return view("pages.users.edit")
                ->with("user", $user)
                ->with("roles", $roles);   
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name" => "required|min:3|max:100|regex:/\w+\s\w+/",
            "email" => "required|email",
            "role" => "required",
            "status" => "required"
        ], [
            'required' => "O campo :attribute precisa esta preenchido", 
            'email' => "O campo :attribute precisa ser um email válido", 
            'min' => "O campo :attribute precisa ter no mínimo :min caracteres", 
            'max' => "O campo :attribute precisa ter no mínimo :max caracteres", 
            'name.regex' => 'O campo nome precisa ser seu nome completo.'
        ]);

        try{

            DB::beginTransaction();

            $user = User::findOrFail($request->input('id'));
            $user->name = $request->input("name");
            $user->email = $request->input("email");
            $user->role_id = $request->input("role");
            $user->status = $request->input("status") == "on" ? true : false;

            if($request->input("password")) {
                $rules['password'] = [
                    'required',
                    'min:6',
                    'regex:/[A-Z]/',
                    'regex:/[a-z]/',
                    'regex:/\d/',
                ];

                if ($request->filled('password')) {
                    $user->password = Hash::make($request->input('password'));
                }
            }

            $user->save();

            DB::commit();

        } catch (QueryException $e) {
            DB::rollBack();

            if ($e->errorInfo[1] == 1062) { // Código de erro para duplicação no MySQL
                return redirect()->back()->with("error", "O email informado já está em uso. Por favor, escolha outro email.")->withInput();
            }
            
            return redirect()->back()->with("error", "Erro ao salvar usuário no banco de dados: " . $e->getMessage())->withInput();
        }
        
        
        return redirect()->route('users')->with("success", "O usuário {$user->name} foi editado com sucesso.");
    }


    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $name = $user->name;

            $user->delete();

            return redirect()
                ->route('users')
                ->with('success', "Usuário {$name} excluído com sucesso!");
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('users')
                ->with('error', 'Usuário não encontrado.');
        } catch (QueryException $e) {
            // Verifica se o erro é de integridade referencial (chave estrangeira)
            if ($e->getCode() === '23000') {
                return redirect()
                    ->route('users')
                    ->with('error', 'Não é possível excluir este usuário porque ele está vinculado a outros registros.');
            }

            return redirect()
                ->route('users')
                ->with('error', 'Erro no banco de dados: ' . $e->getMessage());
        } catch (Exception $e) {
            return redirect()
                ->route('users')
                ->with('error', 'Erro inesperado ao tentar excluir o usuário: ' . $e->getMessage());
        }
    }
}

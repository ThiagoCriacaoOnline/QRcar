<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function index() {
        return view('Auth.Login');
    }

    public function recuperarSenhaForm() {
        return view('Auth.recuperar-senha');
    }

    public function login(Request $request) {
        $data = $request->input('login');

        // Validação dos dados de entrada
        $validator = Validator::make($data, [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'required' => "O campo :attribute é obrigatório",
            'email.email' => "O campo de email precisa ter um email válido",
            'password.min' => "A senha precisa ter pelo menos :min caracteres"
        ]);

        // Se a validação falhar, retorna erros de validação
        if ($validator->fails()) {
            return redirect()->route('login')
                ->withErrors($validator)
                ->withInput();
        }

        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user()->load('role.permissions');

            if (!$user->status) {

                Auth::logout(); 
                return redirect()->route('login')
                    ->withErrors(['error' => 'Sua conta está inativa. Entre em contato com o suporte.']);
            }

            if (!$user->role->status) {
                Auth::logout(); 
                return redirect()->route('login')
                    ->withErrors(['error' => 'Sue perfil de usuário. Entre em contato com o suporte.']);
            }

            $user->last_login = now();
            $user->save();
            return redirect()->to('/');
        }

        return redirect()->route('login')
            ->withErrors(['error' => 'Credenciais inválidas. Email ou senha incorretos.'])
            ->withInput();
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

    public function enviarToken(Request $request) {
        $validation = Validator::make($request->all(), [
            'email' => "required|email"
        ], [
            'required' => "O campo :attribute precisa estar preenchido.",
            'email' => "O campo de email precisa ser preenchido com um email válido"
        ]);
    
        if ($validation->fails()) {
            return response()->json([
                'error' => 'Credenciais inválidas',
                'messages' => $validation->errors(),
            ], 422); 
        }
    
        $user = User::where('email', $request->input('email'))->first();
        if(!$user) {
            return response()->json([
                'error' => 'Usuário não encontrado',
                'messages' => ['email' => 'Usuário não encontrado.']
            ], 404);
        }
    
        $token = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->input('email')],
            ['token' => Hash::make($token)]
        );
    
        try {
            // Mail::to($request->input('email'))->send(new SendEmail([
            //     "subject" => "Alteração de senha",
            //     "token" => $token,
            //     "email" => $request->input('email'),
            //     "view" => 'mail.reset-password'
            // ]));
            
            return response()->json([
                "status" => 200,
                "success" => true,
                "mensagem" => "O código foi enviado para seu email"
            ], 200);
            
        } catch(Exception $e) {
            return response()->json([
                'error' => 'Erro ao enviar o email',
                'messages' => ['email' => 'Erro ao enviar o email, tente novamente mais tarde!']
            ], 500);
        }
    }

    public function recuperarSenha(Request $request) {
        
        // dd($request->all());
        $data = $request->recuperar;

        $tokenParts = $request->input('token'); // [0 => '12', 1 => '34', 2 => '56']
        $token = implode('', $tokenParts); 
        
        $email = $data['email'];
        $busca = DB::table('password_reset_tokens')->where('email', $email)->first();

        if(!$busca || !Hash::check($token, $busca->token)) {
            return redirect()->route('login.recuperar-senha')
                ->withErrors(['error' => 'Token Inválido.']);
        }

        $validator = Validator::make($data, [
            'password' => ['required', 'min:6', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/\d/'],
            'confirm_password' => ['required', 'same:password']
        ], [
            'password.required' => 'A senha é obrigatória.',
            'password.min' => 'A senha deve ter pelo menos 6 caracteres.',
            'password.regex' => 'A senha deve conter pelo menos uma letra maiúscula, uma letra minúscula e um número.',
            'confirm_password.required' => 'A confirmação de senha é obrigatória.',
            'confirm_password.same' => 'As senhas não coincidem.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator) 
                ->withInput();
        }

        $user = User::where('email', $email)->whereNull('deleted_at')->first();
        
        if (!$user) {
            return redirect()->back()->withErrors(['error' => "Não foi possível realizar esta operação para o usuário {$email} neste momento."]);
        }

        $user->password = Hash::make($request->input('password'));

        try {
            $user->save(); 
        } catch (\PDOException $e) {
            return redirect()->back()->withInput()->with('pdoError', $e->getMessage());
        }

        return redirect()->route('login.form');

    }

}

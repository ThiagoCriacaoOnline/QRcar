<?php

namespace App\Http\Controllers;

use App\Models\Plano;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PlanoController extends Controller
{
    public function index()
    {
        $planos = Plano::with(['assinantes'])->get();
        return view('pages.planos.index', [
            'planos' => $planos
        ]);
    }
    
    public function createForm(){
        return view("pages.planos.save", [
            'acao' => 'criar',
        ]);
    }
    
    public function editForm($id)
    {
        $plano = Plano::findOrFail($id);
        $acao = "editar";
        return view("pages.planos.save", compact("plano", "acao"));
    }

    public function save(Request $request) {

        if($request->input("id")){
            return $this->edit($request);
        } else {
            return $this->create($request);
        }
    }

    private function create(Request $request) {

        $validator = Validator::make($request->all(), [
            'nome' => "required|min:3",
            'tipo' => "required|in:pf,pj",
            'preco' => "required",
            "dias" => 'required',
            "limite_de_veiculos" => "required",
            "preco_extra" => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try{
            DB::beginTransaction();

            $beneficios = json_encode(explode(', ', $request->input('beneficios')));
            $preco = str_replace(',', '.', $request->input('preco'));
            $preco_extra = str_replace(',', '.', $request->input('preco_extra'));

            $plano = new Plano();
            $plano->nome = $request->input("nome");
            $plano->tipo = $request->input("tipo");
            $plano->descricao = $request->input("descricao");
            $plano->preco = $preco;
            $plano->duracao_dias = $request->input("dias");
            $plano->limite_de_veiculos = $request->input("limite_de_veiculos");
            $plano->preco_por_veiculo_extra = $preco_extra;
            $plano->recursos = $beneficios;
            $plano->save();

            DB::commit();

            return redirect()->route("planos.index")->with("success","O plano $plano->nome foi criado com sucesso");
        } catch(Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e)->withInput();
        }
    }

    private function edit(Request $request) {
        if(!$request->input("id")){
            return redirect()->route("planos.index")->with("error","Não foi possivel encontrar o identificador do objeto à ser editado");
        }

        $validator = Validator::make($request->all(), [
            'nome' => "required|min:3",
            'tipo' => "required|in:pf,pj",
            'preco' => "required",
            "dias" => 'required',
            "limite_de_veiculos" => "required",
            "preco_extra" => 'required',
            "id" => "required",
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try{
            DB::beginTransaction();

            $beneficios = json_encode(explode(', ', $request->input('beneficios')));
            $preco = str_replace(',', '.', $request->input('preco'));
            $preco_extra = str_replace(',', '.', $request->input('preco_extra'));

            $plano = Plano::findOrFail($request->input("id"));
            $plano->nome = $request->input("nome");
            $plano->tipo = $request->input("tipo");
            $plano->descricao = $request->input("descricao");
            $plano->preco = $preco;
            $plano->duracao_dias = $request->input("dias");
            $plano->limite_de_veiculos = $request->input("limite_de_veiculos");
            $plano->preco_por_veiculo_extra = $preco_extra;
            $plano->recursos = $beneficios;
            $plano->status = $request->has("status");
            $plano->save();

            DB::commit();

            return redirect()->route("planos.index")->with("success","O plano $plano->nome foi criado com sucesso");
        } catch(Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e)->withInput();
        }

    }
    
    public function destroy($id)
    {
        try{
            $plano = Plano::findOrFail($id);
            $plano->delete();
        } catch(Exception $e) {
            return redirect()->back()->withErrors($e)->withInput();
        }
        return redirect()->route("planos.index")->with("success","O Plano foi Excluido com sucesso");   
    }
}

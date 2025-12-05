<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Marketing\Popups;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PopupsController extends Controller
{
    public function index() {
        $popups = Popups::all();
        return view('pages.Marketing.Popups.index')->with('popups', $popups);
    }

    public function create()
    {
        $totalOrdens = Popups::where('status', '=', true)->count();
        return view('pages.Marketing.Popups.save', [
            'total' => $totalOrdens,
            'acao' => 'criar'
        ]);
    }

    public function editForm($id)
    {
        $popups = Popups::findOrFail($id);
        $totalOrdens = Popups::where('status', '=', true)->count();
        $image = $popups->image 
            ? asset('popups/' . $popups->image) 
            : asset('profile_images/img_padrao.jpg');

        return view('pages.Marketing.Popups.save', [
            "popup" => $popups,
            "total" => $totalOrdens,
            "id" => $id,
            "image"=> $image,
            'acao' => 'editar'
        ]);
    }

    public function save(Request $request) 
    {
        if ($request->has('id')) {
            return $this->update($request);
        }
        return $this->store($request);
    }

    private function store(Request $request)
    {
        $validator = $this->validateSlide($request);
        
        if ($validator->fails()) {
            return redirect()->route('popups.create')
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $order = $request->input('order');
            $this->adjustOrdersForInsert($order);

            $fileName = $this->handleFileUpload($request->file('file'));

            $popups = new Popups();
            $this->fillSlideData($popups, $request, $fileName);
            $popups->save();
            
            DB::commit();

            return redirect()->route('popups.index')->with('success', 'PopUp cadastrado com sucesso');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    private function update(Request $request)
    {
        $popup = Popups::findOrFail($request->id);
        $validator = $this->validateSlide($request, true);
        
        if ($validator->fails()) {
            return redirect()->route('popups.editForm', ['id' => $popup->id])
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $newOrder = $request->input('order');
            $this->adjustOrdersForUpdate($popup->order, $newOrder);

            if ($request->hasFile("file")) {
                $this->deleteOldFile($popup->image);
                $fileName = $this->handleFileUpload($request->file("file"));
                $popup->image = $fileName;
            }

            $this->fillSlideData($popup, $request);
            $popup->status = $request->input("status") == "on" ? true : false;
            $popup->save();

            DB::commit();

            return redirect()->route('popups.index')->with('success', 'PopUp atualizado com sucesso.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('popups.index')->with('error', 'Erro ao atualizar PopUp: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $popup = Popups::findOrFail($id);
            $imagePath = public_path('popups/' . $popup->image);
            $orderToRemove = $popup->order;

            $popup->delete();

            DB::table('tb_marketing_popups')
                ->where('order', '>', $orderToRemove)
                ->decrement('order');

            if (file_exists($imagePath)) {
                unlink($imagePath); 
            }

            return redirect()->route('popups.index')->with('success', 'Popup excluído com sucesso.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('popups.index')->with('error', 'Popup não encontrado.');
        } catch (Exception $e) {
            return redirect()->route('popups.index')->with('error', 'Ocorreu um erro ao excluir o Popup.');
        }
    }

    // Helper Methods
    private function validateSlide(Request $request, $isUpdate = false)
    {
        $rules = [
            'title' => 'required',
            'redirection_type' => 'nullable|in:external,internal',
            'url' => 'nullable|url|required_if:redirection_type,external',
            'internal_service' => 'nullable|string|required_if:redirection_type,internal',
            'target' => 'nullable|string|required_if:redirection_type,external|in:new_screen,current_screen'
        ];

        if (!$isUpdate) {
            $rules['file'] = 'required|file|mimes:pdf,ppt,pptx,jpeg,png|max:10240';
        } else {
            $rules['file'] = 'nullable|file|mimes:pdf,ppt,pptx,jpeg,png|max:10240';
        }

        $messages = [
            'required' => "O campo :attribute é obrigatório",
            'url.required_if' => "O campo URL é obrigatório para redirecionamentos externos.",
            'internal_service.required_if' => "O campo Serviço Interno é obrigatório para redirecionamentos internos.",
            'target.required_if' => "O campo Comportamento do Redirecionamento é obrigatório para redirecionamentos externos.",
        ];

        return Validator::make($request->all(), $rules, $messages);
    }

    private function handleFileUpload($file)
    {
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        $publicPath = public_path('popups');

        if (!file_exists($publicPath)) {
            mkdir($publicPath, 0777, true); 
        }
        $file->move($publicPath, $fileName);
        
        return $fileName;
    }

    private function deleteOldFile($filename)
    {
        if ($filename && file_exists(public_path('popups/' . $filename))) {
            unlink(public_path('popups/' . $filename));
        }
    }

    private function fillSlideData($popup, $request, $fileName = null)
    {
        if ($fileName) {
            $popup->image = $fileName;
        }
        $popup->title = $request->input('title');
        $popup->description = $request->input('description');
        $popup->order = $request->input('order');
        $popup->redirect_type = $request->input('redirection_type') ?? null;
        $popup->url = $request->input('url');
        $popup->internal_service = $request->input('internal_service');
        $popup->target = $request->input('target');
    }

    private function adjustOrdersForInsert($order)
    {
        DB::table('tb_marketing_popups')
            ->where('order', '>=', $order)
            ->increment('order');
    }

    private function adjustOrdersForUpdate($oldOrder, $newOrder)
    {
        if ($newOrder < $oldOrder) {
            DB::table('tb_marketing_popups')
                ->whereBetween('order', [$newOrder, $oldOrder - 1])
                ->increment('order');
        } elseif ($newOrder > $oldOrder) {
            DB::table('tb_marketing_popups')
                ->whereBetween('order', [$oldOrder + 1, $newOrder])
                ->decrement('order');
        }
    }
}

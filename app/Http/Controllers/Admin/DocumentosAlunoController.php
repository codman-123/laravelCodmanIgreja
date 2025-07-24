<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\documentos\CreateDocumentoAlunoRequest;
use App\Http\Requests\documentos\UpdateDocumentoAlunoRequest;
use App\Models\DocumentoAluno;
use App\Models\Sede;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentosAlunoController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $documentos = DocumentoAluno::has('aluno')->get();
        $alunos = User::whereNivelAcessoId("4")->get();
        $sedes = Sede::all();
        if(Auth::user()->nivel_acesso_id == 2){
            
            $documentos = DocumentoAluno::has("aluno")->whereSedeId(Auth::user()->sede_id)->get();
            $alunos = User::whereNivelAcessoId("4")->whereSedeId(Auth::user()->sede_id)->get();
        }
        return view('admin.menu.academico.documentos_alunos',compact("sedes",'alunos','documentos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateDocumentoAlunoRequest $request)
    {
        $requestAll = $request->all();
        $path = $request->path->store('documentos/alunos','public'); 
        $requestAll["path"] = $path;
        DocumentoAluno::create($requestAll);
        session()->flash("doc.store","value");
        return to_route('admin.menu.alunos.documentos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $curso = DocumentoAluno::find($id);
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $curso = DocumentoAluno::find($id);
        return response()->json([
            "curso" => $curso,
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDocumentoAlunoRequest $request, string $id)
    {
        $documento = DocumentoAluno::find($id);
        $requestAll = $request->all();
        if($request->has('path') && $request->path != null && !empty($request->path)){
            Storage::disk('public')->delete($documento->capa);
            $path = $request->capa->store('documentos/alunos','public'); 
            $requestAll["path"] = $path;
        }
        $data = array_filter($requestAll, fn($value) => $value !== null && $value !== '');
        $documento->update($data);
        session()->flash("doc.update","value");
       
       
        return to_route('admin.menu.alunos.documentos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $documento =   DocumentoAluno::find($id);
        DocumentoAluno::destroy($id);
        Storage::disk('public')->delete($documento->path);
        session()->flash("doc.destroy","value");
       
        
        return to_route('admin.menu.alunos.documentos.index');
    }
}

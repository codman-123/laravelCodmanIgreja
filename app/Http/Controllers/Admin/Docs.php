<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\Documento;
use Illuminate\Http\Request;
use Validator;

class Docs extends Controller
{

    public function list()
    {
        $data['docs'] = Documento::orderByDesc('id')->get();
        $data['courses'] = Curso::orderByDesc('id')->get();
        $data['subjects'] = Disciplina::orderByDesc('id')->get();
        return view('admin.menu.documento.documento', $data);
    }


    public function store(Request $request)
    {
        try {
            $field_required = "Campo obrigatório!";

            $validating = Validator::make($request->all(), [
                'description' => 'required|string',
                'course' => 'required|exists:cursos,id',
                'subject' => 'required|exists:disciplinas,id',
                'document_type' => 'required|string',
                'doc' => 'required|file|max:10240|mimes:pdf,doc,docx,png,jpg,jpeg',
            ], [
                'description.required' => $field_required,
                'course.required' => $field_required,
                'subject.required' => $field_required,
                'document_type.required' => $field_required,
                'doc.required' => $field_required,
                'doc.mimes' => 'Tipo de arquivo inválido. Aceita apenas: pdf, doc, docx, png, jpg, jpeg',
                'doc.max' => 'O arquivo não pode ter mais de 10MB.',
            ]);

            if ($validating->fails()) {
                return redirect()->back()->withErrors($validating)->withInput();
            }

            if ($request->hasFile('doc')) {
                $file = $request->file('doc');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('docs'), $fileName);
            } else {
                return redirect()->back()->with('error', 'Ocorreu um erro no upload do arquivo.')->withInput();
            }

            $store = Documento::create([
                'descricao' => $request->description,
                'curso_id' => $request->course,
                'disciplina_id' => $request->subject,
                'tipo' => $request->document_type,
                'path' => 'docs/' . $fileName,
            ]);

            if ($store) {
                return redirect()->back()->with('success', 'Documento salvo com sucesso!');
            }

        } catch (\Exception $error) {
            return redirect()->back()->with('error', 'Erro ao salvar o documento.')->withInput();
        }
    }



    public function update(Request $request, string $id)
    {
        try {
            $field_required = "Campo obrigatório!";

            $validating = Validator::make($request->all(), [
                'description' => 'required|string',
                'course' => 'required|exists:cursos,id',
                'subject' => 'required|exists:disciplinas,id',
                'document_type' => 'required|string',
                'doc' => 'nullable|file|max:10240|mimes:pdf,doc,docx,png,jpg,jpeg',
            ], [
                'description.required' => $field_required,
                'course.required' => $field_required,
                'subject.required' => $field_required,
                'document_type.required' => $field_required,
                'doc.mimes' => 'Tipo de arquivo inválido. Aceita apenas: pdf, doc, docx, png, jpg, jpeg',
                'doc.max' => 'O arquivo não pode ter mais de 10MB.',
            ]);

            if ($validating->fails()) {
                return redirect()->back()->withErrors($validating)->withInput();
            }

            $document = Documento::findOrFail($id);

            if ($request->hasFile('doc')) {
                if ($document->path && file_exists(public_path($document->path))) {
                    unlink(public_path($document->path));
                }

                $file = $request->file('doc');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('docs'), $fileName);
                $document->path = 'docs/' . $fileName;
            }

            $document->descricao = $request->description;
            $document->curso_id = $request->course;
            $document->disciplina_id = $request->subject;
            $document->tipo = $request->document_type;
            $document->save();

            return redirect()->back()->with('success', 'Documento atualizado com sucesso!');

        } catch (\Exception $error) {
            return redirect()->back()->with('error', 'Erro ao atualizar o documento.')->withInput();
        }
    }


    public function remove(string $id)
    {
        try {
            $document = Documento::find($id);
            $remove = Documento::where('id', $id)->delete();
            if ($remove) {
                if ($document->path && file_exists(public_path($document->path))) {
                    unlink(public_path($document->path));
                }
                return redirect()->back()->with('success', 'Documento removido');
            }
        } catch (\Exception $error) {
            return redirect()->back()->with('error', 'Houve um erro ao remover Documento');
        }
    }

}

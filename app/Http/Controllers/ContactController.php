<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        // 1. Pegamos o termo de busca (se houver)
        $search = $request->input('search');

        // 2. Iniciamos a consulta vinculada ao usuário logado
        $query = Auth::user()->contacts();

        // 3. Se houver busca, aplicamos os filtros (usando o WHERE do SQL)
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // 4. Pegamos os resultados ordenados pelo mais recente
        $contacts = $query->latest()->get();

        return view('contacts.index', compact('contacts', 'search'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'type' => 'required',
            'notes' => 'nullable',
            'photo' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            // Salva a imagem na pasta contacts
            $data['photo'] = $request->file('photo')->store('contacts', 'public');
        }

        Auth::user()->contacts()->create($data);

        return redirect()->route('contacts.index')->with('success', 'Contato cadastrado com sucesso!');
    }

    // EDITAR CONTATO
    public function edit(Contact $contact)
    {
        if ($contact->user_id !== Auth::id()) {
            abort(403, 'Acesso negado.');
        }

        return view('contacts.edit', compact('contact'));
    }

    // ATUALIZAR CONTATO
    public function update(Request $request, Contact $contact)
    {
        // ... validação igual ao store ...

        $data = $request->all();

        if ($request->hasFile('photo')) {
            // Apaga a foto antiga se existir
            if ($contact->photo) {
                Storage::disk('public')->delete($contact->photo);
            }
            // Salva a nova
            $data['photo'] = $request->file('photo')->store('contacts', 'public');
        }

        $contact->update($data);
        return redirect()->route('contacts.index')->with('update', 'Contato atualizado com sucesso!');
    }

    // EXCLUIR CONTATO
    public function destroy(Contact $contact)
    {
        if ($contact->user_id !== Auth::id()) {
            abort(403);
        }

        $contact->delete();

        return redirect()->route('contacts.index')->with('delete', 'Contato removido com sucesso!');
    }

    public function exportPdf()
    {
        $contacts = auth()->user()->contacts()->latest()->get();

        // Carrega a view específica para o PDF e passa os contatos
        $pdf = Pdf::loadView('contacts.pdf', compact('contacts'));

        // Faz o download do arquivo com o nome 'agenda.pdf'
        return $pdf->download('minha_agenda.pdf');
    }
}
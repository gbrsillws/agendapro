<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800">
            Editar contato
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-xl rounded-3xl p-8">

                <form method="POST"
                      action="{{ route('contacts.update', $contact) }}"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="space-y-6">

                        <div>
                            <label class="block font-medium">Nome</label>
                            <input type="text" name="name"
                                value="{{ old('name', $contact->name) }}"
                                class="w-full rounded-lg border-gray-300"
                                required>
                        </div>

                        <div>
                            <label class="block font-medium">E-mail</label>
                            <input type="email" name="email"
                                value="{{ old('email', $contact->email) }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block font-medium">Telefone</label>
                            <input type="text" name="phone"
                                value="{{ old('phone', $contact->phone) }}"
                                class="w-full rounded-lg border-gray-300"
                                required>
                        </div>

                        <div>
                            <label class="block font-medium">Tipo</label>
                            <select name="type" class="w-full rounded-lg border-gray-300">
                                <option value="Pessoal" {{ $contact->type == 'Pessoal' ? 'selected' : '' }}>Pessoal</option>
                                <option value="Profissional" {{ $contact->type == 'Profissional' ? 'selected' : '' }}>Profissional</option>
                                <option value="Outro" {{ $contact->type == 'Outro' ? 'selected' : '' }}>Outro</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-medium">Observações</label>
                            <textarea name="notes"
                                class="w-full rounded-lg border-gray-300">{{ old('notes', $contact->notes) }}</textarea>
                        </div>

                        <div>
                            <label class="block font-medium">Foto do contato</label>

                            @if($contact->photo)
                                <img src="{{ asset('storage/'.$contact->photo) }}"
                                     class="w-24 h-24 rounded-full object-cover mb-3">
                            @endif

                            <input type="file" name="photo">
                        </div>

                    </div>

                    <div class="flex justify-between mt-8">
                        <a href="{{ route('contacts.index') }}"
                           class="px-5 py-3 bg-gray-200 rounded-lg">
                            Cancelar
                        </a>

                        <button type="submit"
                            class="px-5 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Salvar alterações
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
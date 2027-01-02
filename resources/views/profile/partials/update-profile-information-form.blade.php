<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <!-- Formulário principal com enctype para aceitar imagens -->
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- FOTO -->
        <div>
            <x-input-label for="foto" value="Foto de Perfil" />
            @if(auth()->user()->foto)
                <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="Foto" class="w-20 h-20 rounded-full object-cover mb-3">
            @endif
            <input id="foto" name="foto" type="file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-700" accept="image/*" />
            <x-input-error class="mt-2" :messages="$errors->get('foto')" />
        </div>

        <!-- NOME -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- USUÁRIO -->
        <div>
            <x-input-label for="usuario" value="Usuário *" />
            <x-text-input id="usuario" name="usuario" type="text" class="mt-1 block w-full" :value="old('usuario', $user->usuario)" required />
            <x-input-error class="mt-2" :messages="$errors->get('usuario')" />
        </div>

        <!-- EMAIL -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- TELEFONE -->
        <div>
            <x-input-label for="telefone" value="Telefone" />
            <x-text-input id="telefone" name="telefone" type="text" class="mt-1 block w-full" :value="old('telefone', $user->telefone)" />
            <x-input-error class="mt-2" :messages="$errors->get('telefone')" />
        </div>

        <!-- DATA DE NASCIMENTO E SEXO 👇 -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <x-input-label for="data_nascimento" value="Data de Nascimento *" />
                <x-text-input id="data_nascimento" name="data_nascimento" type="date" class="mt-1 block w-full" :value="old('data_nascimento', $user->data_nascimento ? \Carbon\Carbon::parse($user->data_nascimento)->format('Y-m-d') : '')" required />
                <x-input-error class="mt-2" :messages="$errors->get('data_nascimento')" />
            </div>
            <div>
                <x-input-label for="sexo" value="Sexo *" />
                <select id="sexo" name="sexo" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                    <option value="" disabled {{ old('sexo', $user->sexo) ? '' : 'selected' }}>Selecione...</option>
                    <option value="Masculino" {{ old('sexo', $user->sexo) === 'Masculino' ? 'selected' : '' }}>Masculino</option>
                    <option value="Feminino" {{ old('sexo', $user->sexo) === 'Feminino' ? 'selected' : '' }}>Feminino</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('sexo')" />
            </div>
        </div>

        <!-- CPF -->
        <div>
            <x-input-label for="cpf" value="CPF (Para residentes no Brasil)" />
            <x-text-input id="cpf" name="cpf" type="text" class="mt-1 block w-full" :value="old('cpf', $user->cpf)" placeholder="000.000.000-00" />
            <x-input-error class="mt-2" :messages="$errors->get('cpf')" />
        </div>

        <!-- PASSAPORTE -->
        <div>
            <x-input-label for="passaporte" value="Passaporte (Para estrangeiros)" />
            <x-text-input id="passaporte" name="passaporte" type="text" class="mt-1 block w-full" :value="old('passaporte', $user->passaporte)" placeholder="Número do Passaporte" />
            <x-input-error class="mt-2" :messages="$errors->get('passaporte')" />
        </div>

        <!-- ENDEREÇO -->
        <div>
            <x-input-label for="endereco" value="Endereço" />
            <x-text-input id="endereco" name="endereco" type="text" class="mt-1 block w-full" :value="old('endereco', $user->endereco)" />
            <x-input-error class="mt-2" :messages="$errors->get('endereco')" />
        </div>

        <!-- PAÍS E CEP -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <x-input-label for="pais" value="País" />
                <x-text-input id="pais" name="pais" type="text" class="mt-1 block w-full" :value="old('pais', $user->pais)" />
                <x-input-error class="mt-2" :messages="$errors->get('pais')" />
            </div>
            <div>
                <x-input-label for="cep" value="CEP" />
                <x-text-input id="cep" name="cep" type="text" class="mt-1 block w-full" :value="old('cep', $user->cep)" />
                <x-input-error class="mt-2" :messages="$errors->get('cep')" />
            </div>
        </div>

        <!-- CIDADE E ESTADO -->
        <div class="grid grid-cols-2 gap-4">
            <div class="relative cidade-profile-wrapper">
                <x-input-label for="cidade" value="Cidade" />
                <div class="relative">
                    <x-text-input id="cidade" name="cidade" type="text" class="mt-1 block w-full pr-9" :value="old('cidade', $user->cidade)" placeholder="Digite para pesquisar..." autocomplete="off" />
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 mt-0.5 pointer-events-none">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </div>
                <div id="dropdown_cidades_profile" class="hidden absolute z-30 mt-1 w-full bg-white border border-gray-200 rounded-xl shadow-lg max-h-52 overflow-y-auto text-sm"></div>
                <x-input-error class="mt-2" :messages="$errors->get('cidade')" />
            </div>
            <div>
                <x-input-label for="estado" value="Estado" />
                <x-text-input id="estado" name="estado" type="text" class="mt-1 block w-full uppercase" :value="old('estado', $user->estado)" placeholder="Ex: SC" />
                <x-input-error class="mt-2" :messages="$errors->get('estado')" />
            </div>
        </div>

        <!-- BOTÃO DE SALVAR -->
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputCidade = document.getElementById('cidade');
            const inputEstado = document.getElementById('estado');
            const dropdown = document.getElementById('dropdown_cidades_profile');

            if (!inputCidade || !dropdown) return;

            let listaCidades = [];
            const normalizar = (str) => str.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

            const carregarCidades = async () => {
                const cacheKey = 'ibge_municipios_v2';
                try {
                    const cached = localStorage.getItem(cacheKey);
                    if (cached) listaCidades = JSON.parse(cached);
                } catch (e) {}

                if (!listaCidades || !listaCidades.length) {
                    try {
                        const res = await fetch('https://servicodados.ibge.gov.br/api/v1/localidades/municipios?orderBy=nome');
                        if (!res.ok) return;
                        const data = await res.json();
                        listaCidades = data
                            .map(m => {
                                const uf = m.microrregiao?.mesorregiao?.UF?.sigla
                                    || m['regiao-imediata']?.['regiao-intermediaria']?.UF?.sigla;
                                return uf ? `${m.nome} - ${uf}` : m.nome;
                            })
                            .filter(Boolean);
                        try {
                            localStorage.setItem(cacheKey, JSON.stringify(listaCidades));
                        } catch (e) {}
                    } catch (e) {
                        return;
                    }
                }
            };

            const renderOpcoes = (termo) => {
                if (!listaCidades.length) return;
                const busca = normalizar(termo.trim());
                const filtradas = (busca
                    ? listaCidades.filter(c => normalizar(c).includes(busca))
                    : listaCidades
                ).slice(0, 40);

                dropdown.innerHTML = '';

                if (!filtradas.length) {
                    dropdown.innerHTML = '<div class="px-3 py-2.5 text-xs text-gray-400">Nenhuma cidade brasileira encontrada (digitação livre mantida)</div>';
                } else {
                    filtradas.forEach(itemTexto => {
                        const item = document.createElement('div');
                        item.textContent = itemTexto;
                        item.className = 'px-3 py-2 cursor-pointer hover:bg-gray-100 text-gray-800 font-medium';
                        item.addEventListener('mousedown', (e) => {
                            e.preventDefault();
                            inputCidade.value = itemTexto;
                            const idx = itemTexto.lastIndexOf(' - ');
                            if (inputEstado && idx !== -1) {
                                inputEstado.value = itemTexto.slice(idx + 3).trim().toUpperCase();
                            }
                            dropdown.classList.add('hidden');
                        });
                        dropdown.appendChild(item);
                    });
                }
                dropdown.classList.remove('hidden');
            };

            inputCidade.addEventListener('focus', () => renderOpcoes(inputCidade.value));
            inputCidade.addEventListener('input', () => renderOpcoes(inputCidade.value));
            inputCidade.addEventListener('blur', () => {
                setTimeout(() => {
                    dropdown.classList.add('hidden');
                }, 150);
            });

            carregarCidades();
        });
    </script>
</section>
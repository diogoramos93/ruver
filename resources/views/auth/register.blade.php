<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro - {{ config('app.name', 'Ruver') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased min-h-screen flex flex-col bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">

    <div class="flex-grow flex flex-col items-center justify-center p-4 py-10">
        <!-- Card de Registro -->
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 w-full max-w-2xl p-8 sm:p-10 relative overflow-hidden">
            
            <div class="absolute top-0 left-0 w-full h-2 bg-black"></div>

            <!-- Header -->
            <div class="text-center mb-8 mt-2">
                <a href="{{ route('home') }}" class="inline-block mb-5">
                    <img src="{{ asset('images/1-Ruver Logo.svg') }}" alt="Ruver" class="h-10 w-auto mx-auto transition-transform hover:scale-105">
                </a>
                <h2 class="text-2xl font-extrabold text-gray-900">Crie sua conta</h2>
                <p class="text-sm text-gray-500 mt-1">Junte-se a nós e garanta sua vaga nos melhores eventos.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Nome Completo -->
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-sm font-bold text-gray-700 mb-1.5">Nome Completo *</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="Digite seu nome completo">
                        @error('name') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- E-mail -->
                    <div class="sm:col-span-2">
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-1.5">E-mail *</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="exemplo@email.com">
                        @error('email') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- CPF -->
                    <div>
                        <label for="cpf" class="block text-sm font-bold text-gray-700 mb-1.5">CPF</label>
                        <input id="cpf" type="text" name="cpf" value="{{ old('cpf') }}" inputmode="numeric" maxlength="14"
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="000.000.000-00">
                        @error('cpf') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- Passaporte -->
                    <div>
                        <label for="passaporte" class="block text-sm font-bold text-gray-700 mb-1.5">Passaporte</label>
                        <input id="passaporte" type="text" name="passaporte" value="{{ old('passaporte') }}" 
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="Para estrangeiros">
                        @error('passaporte') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>
                    
                    <div class="sm:col-span-2 -mt-3 mb-1">
                        <p class="text-xs text-gray-500 font-medium">* Preencha obrigatoriamente o CPF ou o Passaporte.</p>
                    </div>

                    <!-- Data de Nascimento -->
                    <div>
                        <label for="data_nascimento" class="block text-sm font-bold text-gray-700 mb-1.5">Data de Nascimento *</label>
                        <input id="data_nascimento" type="date" name="data_nascimento" value="{{ old('data_nascimento') }}" required
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition text-gray-600">
                        @error('data_nascimento') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- Telefone -->
                    <div>
                        <label for="telefone" class="block text-sm font-bold text-gray-700 mb-1.5">WhatsApp / Telefone *</label>
                        <input id="telefone" type="text" name="telefone" value="{{ old('telefone') }}" required inputmode="tel" maxlength="20"
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="+00(00) 00000-0000">
                        @error('telefone') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- Senha -->
                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-700 mb-1.5">Senha *</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" 
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="••••••••">
                        @error('password') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <!-- Confirmar Senha -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-1.5">Confirmar Senha *</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black px-4 py-3 text-sm transition"
                               placeholder="••••••••">
                        @error('password_confirmation') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Aceite dos Termos de Uso -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                    <label class="flex items-start gap-3 cursor-pointer select-none">
                        <input id="aceite_termos" type="checkbox" name="aceite_termos" value="1" {{ old('aceite_termos') ? 'checked' : '' }} required
                               class="mt-0.5 rounded border-gray-300 text-black focus:ring-black w-4 h-4 shrink-0 cursor-pointer">
                        <span class="text-xs text-gray-600 leading-relaxed">
                            Li e concordo com os
                            <button type="button" id="btnAbrirTermosCadastro"
                                    class="font-extrabold text-gray-900 underline hover:text-black">
                                Termos de Uso
                            </button>
                            da plataforma. *
                        </span>
                    </label>
                    @error('aceite_termos') <p class="text-red-500 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                </div>

                <!-- Botão de Cadastro -->
                <button type="submit" class="w-full bg-black hover:bg-gray-800 text-white font-bold py-4 px-4 rounded-xl shadow-md transition-all flex justify-center items-center mt-6 group">
                    Criar Minha Conta
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </form>

            <!-- Link de Login -->
            <div class="mt-8 text-center text-sm text-gray-600 border-t border-gray-100 pt-6">
                Já possui uma conta? 
                <a href="{{ route('login') }}" class="font-extrabold text-black hover:underline transition">Faça login aqui</a>
            </div>

        </div>
        
        <!-- Rodapé -->
        <div class="mt-8 w-full text-center text-xs text-gray-400 font-medium">
            &copy; {{ date('Y') }} {{ config('app.name', 'Ruver') }}. Todos os direitos reservados.
        </div>
    </div>

    <!-- Modal Termos de Uso (Texto Puro) -->
    <div id="modalTermosCadastro" class="fixed inset-0 z-50 hidden bg-black/75 backdrop-blur-sm flex items-center justify-center p-4">
        <div id="boxModalTermosCadastro" class="bg-white rounded-3xl max-w-xl w-full max-h-[80vh] flex flex-col shadow-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-gray-900">Termos de Uso</h3>
                <button type="button" id="btnFecharTermosCadastro" class="text-gray-400 hover:text-black text-2xl font-bold leading-none">&times;</button>
            </div>
            <div id="textoTermosCadastro" class="p-6 overflow-y-auto text-sm text-gray-700 whitespace-pre-line leading-relaxed">TERMOS DE USO DA PLATAFORMA

Esta plataforma atua como ambiente digital de intermediação de inscrições e divulgação de eventos esportivos promovidos por organizadores independentes.

Ao concluir sua inscrição, você declara estar ciente e concordar com as seguintes condições:

1. Papel da Plataforma e Responsabilidade do Organizador
A plataforma limita sua atuação à divulgação dos eventos e ao processamento tecnológico das inscrições e pagamentos. A organização, realização, segurança, percurso, entrega de kits, cronometragem e eventuais alterações ou cancelamentos do evento são de responsabilidade exclusiva do respectivo organizador. Antes de finalizar a compra, leia atentamente o regulamento do evento.

2. Nota Fiscal
Por atuar como intermediadora tecnológica, a emissão da Nota Fiscal referente ao valor da inscrição é de responsabilidade integral do organizador do evento, devendo ser solicitada diretamente a ele.

3. Pagamentos e Confirmação
a) Boleto Bancário: está condicionado ao pagamento até a data de vencimento; o não pagamento no prazo acarreta o cancelamento automático da inscrição e a liberação da vaga.
b) PIX e Cartão de Crédito: possuem confirmação imediata após a aprovação da operadora, podendo passar por análise antifraude com prazo de confirmação de até 24 horas.

4. Veracidade dos Dados e Benefícios Legais
Todos os dados informados no cadastro e no checkout devem ser verídicos e completos. Em caso de informações falsas ou uso indevido de descontos legais (como meia-entrada para pessoas com 60 anos ou mais ou categorias PCD), a inscrição poderá ser cancelada, sem prejuízo das medidas legais cabíveis.

5. Cancelamentos e Reembolsos
O direito de arrependimento previsto no art. 49 do Código de Defesa do Consumidor (até 7 dias corridos após a compra, desde que solicitado antes da realização do evento) é respeitado. Após esse prazo, eventuais pedidos de cancelamento, reembolso ou transferência de titularidade seguem exclusivamente as regras definidas no regulamento do organizador do evento.

6. Privacidade e Compartilhamento de Dados (LGPD)
Os dados pessoais informados na inscrição não são comercializados. Eles são compartilhados apenas com o organizador do evento e parceiros estritamente necessários para a operação da prova (como cronometragem, seguradora e atendimento ao atleta).

7. Comunicações
Ao se inscrever, você receberá comunicações essenciais sobre o seu pedido e o evento (como comprovante, código de check-in e avisos operacionais), podendo cancelar o recebimento de novidades sobre próximos eventos a qualquer momento pelo link de descadastramento nos e-mails.</div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-2">
                <button type="button" id="btnCancelarTermosCadastro" class="text-xs font-bold text-gray-600 hover:text-black px-4 py-2.5 rounded-xl transition">
                    Fechar
                </button>
                <button type="button" id="btnAceitarTermosCadastro" class="bg-black hover:bg-gray-800 text-white text-xs font-extrabold px-5 py-2.5 rounded-xl transition">
                    Li e concordo
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cpfInput = document.getElementById('cpf');
            const telInput = document.getElementById('telefone');

            if (cpfInput) {
                const aplicarMascaraCpf = (valor) => {
                    let v = valor.replace(/\D/g, '').slice(0, 11);
                    v = v.replace(/(\d{3})(\d)/, '$1.$2');
                    v = v.replace(/(\d{3})(\d)/, '$1.$2');
                    v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                    return v;
                };
                cpfInput.addEventListener('input', function () {
                    this.value = aplicarMascaraCpf(this.value);
                });
            }

            if (telInput) {
                const aplicarMascaraTel = (valor) => {
                    if (valor.trim().startsWith('+')) {
                        return '+' + valor.replace(/[^\d\s()-]/g, '').slice(0, 19);
                    }
                    let v = valor.replace(/\D/g, '').slice(0, 11);
                    if (v.length > 10) {
                        v = v.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
                    } else if (v.length > 6) {
                        v = v.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
                    } else if (v.length > 2) {
                        v = v.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
                    } else if (v.length > 0) {
                        v = v.replace(/^(\d*)/, '($1');
                    }
                    return v;
                };
                telInput.addEventListener('input', function () {
                    this.value = aplicarMascaraTel(this.value);
                });
            }

            const modalTermos = document.getElementById('modalTermosCadastro');
            const boxModalTermos = document.getElementById('boxModalTermosCadastro');
            const btnAbrirTermos = document.getElementById('btnAbrirTermosCadastro');
            const btnFecharTermos = document.getElementById('btnFecharTermosCadastro');
            const btnCancelarTermos = document.getElementById('btnCancelarTermosCadastro');
            const btnAceitarTermos = document.getElementById('btnAceitarTermosCadastro');
            const checkboxTermos = document.getElementById('aceite_termos');

            const abrirModal = () => {
                if (modalTermos) modalTermos.classList.remove('hidden');
            };

            const fecharModal = () => {
                if (modalTermos) modalTermos.classList.add('hidden');
            };

            if (btnAbrirTermos) btnAbrirTermos.addEventListener('click', abrirModal);
            if (btnFecharTermos) btnFecharTermos.addEventListener('click', fecharModal);
            if (btnCancelarTermos) btnCancelarTermos.addEventListener('click', fecharModal);

            if (btnAceitarTermos) {
                btnAceitarTermos.addEventListener('click', function () {
                    if (checkboxTermos) checkboxTermos.checked = true;
                    fecharModal();
                });
            }

            if (modalTermos) {
                modalTermos.addEventListener('click', fecharModal);
            }

            if (boxModalTermos) {
                boxModalTermos.addEventListener('click', function (e) {
                    e.stopPropagation();
                });
            }
        });
    </script>

</body>
</html>
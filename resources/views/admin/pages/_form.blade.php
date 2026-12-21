@php
    $isEdit = isset($page) && $page->exists;
    $statusAtual = old('status', $isEdit ? $page->status : 'publicada');
    $rodapeAtual = old('exibir_no_rodape', $isEdit ? $page->exibir_no_rodape : false);
@endphp

<div class="space-y-6">
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl text-xs font-bold space-y-1">
            @foreach ($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Título -->
    <div>
        <label for="titulo" class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1.5">Título da Página *</label>
        <input id="titulo" type="text" name="titulo" value="{{ old('titulo', $isEdit ? $page->titulo : '') }}" required
               placeholder="Ex: Termos de Uso ou Política de Privacidade"
               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black text-sm px-4 py-2.5">
    </div>

    <!-- Slug / URL Amigável -->
    <div>
        <label for="slug" class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1.5">Slug / URL Amigável *</label>
        <div class="flex rounded-xl shadow-sm border border-gray-300 overflow-hidden focus-within:ring-1 focus-within:ring-black focus-within:border-black">
            <span class="inline-flex items-center px-3 bg-gray-100 text-gray-500 text-xs font-mono border-r border-gray-300 select-none">
                {{ url('/p') }}/
            </span>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $isEdit ? $page->slug : '') }}" required
                   placeholder="termos-de-uso"
                   class="flex-1 border-0 focus:ring-0 text-sm font-mono px-3 py-2.5 text-gray-800">
        </div>
        <p class="text-[11px] text-gray-500 mt-1.5">Gerado automaticamente a partir do título, mas você pode personalizar como quiser.</p>
    </div>

    <!-- Conteúdo (Markdown com barra de formatação) -->
    <div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-1.5">
            <label for="conteudo" class="block text-xs font-bold text-gray-700 uppercase tracking-wide">Conteúdo da Página *</label>
            <div class="flex flex-wrap gap-1.5">
                <button type="button" onclick="inserirMarkdown('## ', '')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-[11px] font-bold text-gray-700 transition">H2 Título</button>
                <button type="button" onclick="inserirMarkdown('### ', '')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-[11px] font-bold text-gray-700 transition">H3 Subtítulo</button>
                <button type="button" onclick="inserirMarkdown('**', '**')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-[11px] font-bold text-gray-900 transition">Negrito</button>
                <button type="button" onclick="inserirMarkdown('*', '*')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-[11px] italic font-semibold text-gray-700 transition">Itálico</button>
                <button type="button" onclick="inserirMarkdown('- ', '')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-[11px] font-bold text-gray-700 transition">• Lista</button>
                <button type="button" onclick="inserirMarkdown('1. ', '')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-[11px] font-bold text-gray-700 transition">1. Lista</button>
                <button type="button" onclick="inserirMarkdown('[texto do link](https://', ')')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-[11px] font-bold text-indigo-700 transition">Link</button>
            </div>
        </div>
        <textarea id="conteudo" name="conteudo" rows="14" required
                  placeholder="## 1. Aceitação dos Termos&#10;&#10;Ao acessar a plataforma...&#10;&#10;- Item 1&#10;- Item 2"
                  class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black text-sm font-mono p-4 leading-relaxed">{{ old('conteudo', $isEdit ? $page->conteudo : '') }}</textarea>
        <p class="text-[11px] text-gray-500 mt-1.5">Suporta títulos (<code>##</code>), parágrafos, <strong>**negrito**</strong> e listas (<code>- item</code>). Tags HTML perigosas são removidas automaticamente.</p>
    </div>

    <!-- Status e Opção de Rodapé -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2 border-t border-gray-100">
        <div>
            <label for="status" class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1.5">Status *</label>
            <select id="status" name="status" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black text-sm px-4 py-2.5">
                <option value="publicada" {{ $statusAtual === 'publicada' ? 'selected' : '' }}>Publicada (Link público ativo)</option>
                <option value="rascunho" {{ $statusAtual === 'rascunho' ? 'selected' : '' }}>Rascunho (Inativa — retorna 404)</option>
            </select>
        </div>

        <div class="flex items-start md:items-center pt-2 md:pt-6">
            <label class="inline-flex items-start space-x-2.5 cursor-pointer">
                <input type="checkbox" name="exibir_no_rodape" value="1" {{ $rodapeAtual ? 'checked' : '' }}
                       class="mt-0.5 rounded border-gray-300 text-black shadow-sm focus:ring-black w-4 h-4">
                <span class="text-xs text-gray-600 leading-snug">
                    <strong class="block text-gray-800">Marcar para rodapé (Opcional)</strong>
                    Deixa sinalizado caso você queira exibir este link no rodapé futuramente.
                </span>
            </label>
        </div>
    </div>
</div>

<script>
    function slugifyTexto(texto) {
        return texto
            .toString()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    function inserirMarkdown(prefixo, sufixo) {
        const textarea = document.getElementById('conteudo');
        if (!textarea) return;

        const inicio = textarea.selectionStart;
        const fim = textarea.selectionEnd;
        const selecionado = textarea.value.substring(inicio, fim);
        const textoInserido = prefixo + (selecionado || (sufixo ? 'texto' : 'Título ou item')) + sufixo;

        textarea.value = textarea.value.substring(0, inicio) + textoInserido + textarea.value.substring(fim);
        textarea.focus();
        textarea.selectionStart = inicio + prefixo.length;
        textarea.selectionEnd = inicio + textoInserido.length - sufixo.length;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const tituloInput = document.getElementById('titulo');
        const slugInput = document.getElementById('slug');
        if (!tituloInput || !slugInput) return;

        let slugEditadoManualmente = {{ $isEdit ? 'true' : 'false' }};

        slugInput.addEventListener('input', function () {
            slugEditadoManualmente = this.value.trim().length > 0;
        });

        tituloInput.addEventListener('input', function () {
            if (!slugEditadoManualmente) {
                slugInput.value = slugifyTexto(this.value);
            }
        });
    });
</script>

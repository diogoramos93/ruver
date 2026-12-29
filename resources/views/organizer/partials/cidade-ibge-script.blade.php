<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Autocomplete de Cidades (IBGE) + preenchimento automático do Estado
        const inputCidade = document.getElementById('evento_cidade');
        const inputEstado = document.getElementById('evento_estado');
        const dropdown = document.getElementById('dropdown_cidades_evento');

        if (!inputCidade || !dropdown) return;

        let listaCidades = [];
        const normalizar = (str) => str.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

        const separarCidadeUf = (texto) => {
            const idx = texto.lastIndexOf(' - ');
            if (idx === -1) {
                return { cidade: texto.trim(), uf: '' };
            }
            return {
                cidade: texto.slice(0, idx).trim(),
                uf: texto.slice(idx + 3).trim().toUpperCase(),
            };
        };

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
                dropdown.innerHTML = '<div class="px-3 py-2.5 text-xs text-gray-400">Nenhuma cidade encontrada</div>';
            } else {
                filtradas.forEach(itemTexto => {
                    const item = document.createElement('div');
                    item.textContent = itemTexto;
                    item.className = 'px-3 py-2 cursor-pointer hover:bg-gray-100 text-gray-800 font-medium';
                    item.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        const { cidade, uf } = separarCidadeUf(itemTexto);
                        inputCidade.value = cidade;
                        if (inputEstado && uf) inputEstado.value = uf;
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
                if (!listaCidades.length) return;

                const cidadeDigitada = inputCidade.value.trim();
                if (!cidadeDigitada) return;

                const cidadeNorm = normalizar(cidadeDigitada);
                const matches = listaCidades
                    .map(separarCidadeUf)
                    .filter(item => normalizar(item.cidade) === cidadeNorm);

                if (!matches.length) {
                    inputCidade.value = '';
                    if (inputEstado) inputEstado.value = '';
                    return;
                }

                const ufAtual = inputEstado ? inputEstado.value.trim().toUpperCase() : '';
                const matchPorUf = ufAtual ? matches.find(item => item.uf === ufAtual) : null;

                if (matchPorUf) {
                    inputCidade.value = matchPorUf.cidade;
                    if (inputEstado) inputEstado.value = matchPorUf.uf;
                } else if (matches.length === 1) {
                    inputCidade.value = matches[0].cidade;
                    if (inputEstado && matches[0].uf) inputEstado.value = matches[0].uf;
                }
            }, 150);
        });

        carregarCidades();
    });
</script>

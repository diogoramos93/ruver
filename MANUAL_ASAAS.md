# Manual de Configuração do Asaas para Organizadores (Ruver)

Guia prático para solicitar e orientar novos clientes/organizadores na criação da conta no **Asaas**, geração das credenciais de API e configuração correta do **Webhook** de confirmação automática de pagamentos no Ruver.

> **Antes de enviar ao cliente:** substitua `https://SEU-DOMINIO.com.br` pelo domínio oficial de produção da plataforma Ruver (ex.: `https://ruver.com.br`).
>
> **URL completa do Webhook:**
> ```text
> https://SEU-DOMINIO.com.br/webhook/asaas
> ```

---

## Passo 1 — Criar e validar a conta no Asaas

1. Acesse o site oficial de produção: **https://www.asaas.com** *(não usar o Sandbox para vendas reais)*.
2. Crie a conta (preferencialmente com o **CNPJ** da organização ou CPF do responsável).
3. Complete todos os dados cadastrais, envie os documentos solicitados e cadastre a conta bancária de recebimento.
4. Aguarde a **aprovação da conta** pelo Asaas (sem a aprovação, não é possível gerar cobranças reais nem receber via PIX em produção).

---

## Passo 2 — Gerar a Chave de API e copiar o Wallet ID

1. No painel do Asaas, acesse **Integrações** (menu do perfil/engrenagem → **Integrações**).
2. Na aba **Chaves de API**, clique em **Gerar nova chave de API**.
   - Use um nome fácil de identificar, como `Ruver - Inscrições`.
   - **Copie e guarde a chave imediatamente** (normalmente o Asaas exibe a chave completa apenas uma vez).
3. Na mesma área de **Integrações**, localize e copie o **Wallet ID** (identificador da carteira).

---

## Passo 3 — Configurar o Webhook

Ainda em **Integrações**, acesse **Webhooks** e clique em **Adicionar Webhook** (ou **Configurar**):

1. **Status / Ativo:** **Sim / Ativo**
2. **URL do Webhook:**
   ```text
   https://SEU-DOMINIO.com.br/webhook/asaas
   ```
3. **E-mail para notificações de erro:** e-mail do responsável ou da equipe técnica.
4. **Versão da API:** `v3`
5. **Token de autenticação (cabeçalho `asaas-access-token`):**
   - Crie uma senha forte e exclusiva (letras e números, **sem espaços**).
   - Guarde esse valor — ele deve ser colado **exatamente igual** no painel do Ruver.
6. **Fila de sincronização:** **Ativa / Habilitada** (tipo de envio **Sequencial**).
7. Clique em **Salvar** após marcar os eventos abaixo.

### Eventos do Webhook — Quais marcar

Marque **apenas estes 5 eventos** (são os processados pelo `app/Http/Controllers/WebhookAsaasController.php`):

| Marcar | Evento no Asaas | Descrição | Ação no Ruver |
| :---: | :--- | :--- | :--- |
| ✅ | `PAYMENT_CONFIRMED` | Cobrança confirmada (pagamento efetuado, saldo ainda não liberado) | Marca o pedido como `pago` |
| ✅ | `PAYMENT_RECEIVED` | Cobrança recebida | Marca o pedido como `pago` |
| ✅ | `PAYMENT_OVERDUE` | Cobrança vencida | Cancela o pedido e devolve estoque (se ainda não estiver `pago`) |
| ✅ | `PAYMENT_DELETED` | Cobrança removida | Cancela o pedido e devolve estoque (se ainda não estiver `pago`) |
| ✅ | `PAYMENT_REFUNDED` | Cobrança estornada | Cancela o pedido e devolve estoque *(hoje só atua se o pedido ainda não estiver `pago`; já fica pronto para uso futuro)* |

**Demais eventos podem ficar DESMARCADOS** (`PAYMENT_CREATED`, `PAYMENT_UPDATED`, `PAYMENT_BANK_SLIP_VIEWED`, `PAYMENT_CHECKOUT_VIEWED`, `PAYMENT_AUTHORIZED`, `PAYMENT_AWAITING_RISK_ANALYSIS`, `PAYMENT_APPROVED_BY_RISK_ANALYSIS`, `PAYMENT_REPROVED_BY_RISK_ANALYSIS`, `PAYMENT_ANTICIPATED`, `PAYMENT_RESTORED`, `PAYMENT_REFUND_IN_PROGRESS`, `PAYMENT_REFUND_DENIED`, `PAYMENT_RECEIVED_IN_CASH_UNDONE`, `PAYMENT_CHARGEBACK_REQUESTED`, `PAYMENT_CHARGEBACK_DISPUTE`, `PAYMENT_AWAITING_CHARGEBACK_REVERSAL`, `PAYMENT_DUNNING_RECEIVED`, `PAYMENT_DUNNING_REQUESTED`, `PAYMENT_BANK_SLIP_CANCELLED`, `PAYMENT_CREDIT_CARD_CAPTURE_REFUSED`, `PAYMENT_CREDIT_CARD_INVALID`, `PAYMENT_PARTIALLY_REFUNDED`, `PAYMENT_SPLIT_*`).

> Marcar eventos não utilizados apenas gera registros desnecessários em `storage/logs/laravel.log` e aumenta o volume na fila do webhook.
>
> *(Opcional apenas para monitoramento manual em log: `PAYMENT_REPROVED_BY_RISK_ANALYSIS`, `PAYMENT_CHARGEBACK_REQUESTED` e `PAYMENT_SPLIT_DIVERGENCE_BLOCK` — hoje não executam ação automática.)*

---

## Passo 4 — Preencher as credenciais no Ruver

O próprio organizador deve acessar:

**Painel do Organizador (`/painel`) → Configurações → Métodos de Pagamento → ASAAS**

| Campo no Ruver | O que preencher |
| :--- | :--- |
| **API Key** | Chave de API de produção gerada no Passo 2 |
| **Wallet ID (Split)** | Wallet ID da conta Asaas do organizador |
| **Token do Webhook** | O **mesmo** Token de autenticação criado no Passo 3 |

Depois, clicar em **Salvar Configurações**.

> **Segurança:** oriente o cliente a **não** enviar API Key nem Token do Webhook em grupos abertos. O ideal é o próprio organizador preencher direto em `/painel/configuracoes` ou enviar por canal privado.

---

## Modelo pronto de mensagem (WhatsApp / E-mail)

```text
Olá, [Nome]! Tudo bem?

Para ativar o recebimento das inscrições direto na sua conta (com confirmação automática de PIX, Boleto e Cartão), preciso que você configure sua conta no Asaas seguindo este passo a passo rápido:

1) Crie e valide sua conta em: https://www.asaas.com
   (Finalize o envio dos documentos e aguarde a aprovação da conta.)

2) Em Configurações/Perfil → Integrações:
   - Gere uma Chave de API (Produção) e copie na hora.
   - Copie também o seu Wallet ID.

3) Ainda em Integrações → Webhooks → Adicionar Webhook:
   - Status: Ativo
   - URL: https://SEU-DOMINIO.com.br/webhook/asaas
   - Versão da API: v3
   - Token de autenticação: crie uma senha forte (sem espaços) e guarde ela
   - Fila de sincronização: Ativa (Sequencial)
   - Marque APENAS estes 5 eventos:
     • PAYMENT_CONFIRMED (Cobrança confirmada)
     • PAYMENT_RECEIVED (Cobrança recebida)
     • PAYMENT_OVERDUE (Cobrança vencida)
     • PAYMENT_DELETED (Cobrança removida)
     • PAYMENT_REFUNDED (Cobrança estornada)

4) Acesse seu painel na plataforma → Configurações → Métodos de Pagamento → ASAAS e preencha:
   - API Key
   - Wallet ID (Split)
   - Token do Webhook (exatamente igual ao criado no Asaas)
   Depois clique em "Salvar Configurações".

Quando finalizar, me avise que fazemos um pedido teste de valor baixo para confirmar que o pagamento aprova automaticamente!
```

---

## Checklist do Super Admin (antes de liberar vendas reais)

- [ ] No `.env` de produção, confirmar `ASAAS_ENV=production` e `ASAAS_MASTER_WALLET_ID` preenchido (para o split da taxa da plataforma cair na conta master).
- [ ] Confirmar que `https://SEU-DOMINIO.com.br/webhook/asaas` responde publicamente (a rota `POST /webhook/asaas` já está liberada de CSRF em `bootstrap/app.php`).
- [ ] Fazer **1 pedido teste** (ex.: R$ 5,00 no PIX) e verificar se o status muda automaticamente de `pendente` para `pago`.
- [ ] Caso não confirme, verificar `storage/logs/laravel.log`:
  - `Token de autenticação inválido ou não configurado` (HTTP `403`) → o Token no Asaas está diferente do salvo em `/painel/configuracoes`.
  - `Pedido não encontrado para a cobrança` → conferir se a URL do webhook aponta para o mesmo ambiente/banco onde o pedido foi criado.

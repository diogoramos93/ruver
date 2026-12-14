<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AtletaLoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function isPassaporte(): bool
    {
        return $this->input('tipo_documento') === 'passaporte';
    }

    protected function normalizePassport(string $value): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $value) ?? '');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isPassport = $this->isPassaporte();

        return [
            'tipo_documento' => ['nullable', 'in:cpf,passaporte'],
            'cpf' => [
                'required',
                'string',
                'max:20',
                function ($attribute, $value, $fail) use ($isPassport) {
                    if ($isPassport) {
                        $passport = $this->normalizePassport($value);
                        if (strlen($passport) < 5) {
                            $fail('Informe um número de passaporte válido.');
                        }
                        return;
                    }

                    if (strlen(User::normalizeCpf($value)) !== 11) {
                        $fail('Informe um CPF válido com 11 dígitos.');
                    }
                },
            ],
            'telefone' => [
                'required',
                'string',
                'max:20',
                function ($attribute, $value, $fail) use ($isPassport) {
                    $len = strlen(User::normalizePhone($value));
                    if ($isPassport) {
                        if ($len < 7) {
                            $fail('Informe um WhatsApp / Telefone válido.');
                        }
                        return;
                    }

                    if ($len < 10 || $len > 11) {
                        $fail('Informe um WhatsApp / Telefone válido com DDD.');
                    }
                },
            ],
        ];
    }

    /**
     * Mensagens de validação personalizadas.
     */
    public function messages(): array
    {
        return [
            'cpf.required' => $this->isPassaporte()
                ? 'Informe o número do seu passaporte.'
                : 'Informe o seu CPF.',
            'telefone.required' => 'Informe o seu WhatsApp / Telefone.',
        ];
    }

    /**
     * Autentica um atleta (role cliente) por CPF ou Passaporte e Telefone.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $isPassport = $this->isPassaporte();
        $docNormalized = $isPassport
            ? $this->normalizePassport($this->string('cpf')->toString())
            : User::normalizeCpf($this->string('cpf')->toString());

        $phoneDigits = User::normalizePhone($this->string('telefone')->toString());
        $minPhoneLen = $isPassport ? 7 : 10;

        $user = null;

        if (! empty($docNormalized) && strlen($phoneDigits) >= $minPhoneLen) {
            if ($isPassport) {
                // ATENÇÃO: confirme se na tabela `users` a coluna é `passaporte` ou outro nome (ex: `documento_estrangeiro`)
                $candidates = User::where('role', 'cliente')
                    ->whereNotNull('passaporte')
                    ->whereNotNull('telefone')
                    ->where('passaporte', '!=', '')
                    ->where('telefone', '!=', '')
                    ->get();

                $matched = $candidates->filter(function (User $candidate) use ($docNormalized, $phoneDigits) {
                    $dbPassport = $this->normalizePassport((string) $candidate->passaporte);
                    $dbPhone = User::normalizePhone((string) $candidate->telefone);

                    return $dbPassport === $docNormalized
                        && strlen($dbPhone) >= 7
                        && $dbPhone === $phoneDigits;
                });

                if ($matched->count() === 1) {
                    $user = $matched->first();
                }
            } elseif (strlen($docNormalized) === 11) {
                $candidates = User::where('role', 'cliente')
                    ->whereNotNull('cpf')
                    ->whereNotNull('telefone')
                    ->where('cpf', '!=', '')
                    ->where('telefone', '!=', '')
                    ->whereRaw("REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), ' ', '') = ?", [$docNormalized])
                    ->get();

                $matched = $candidates->filter(function (User $candidate) use ($phoneDigits) {
                    $dbPhone = User::normalizePhone((string) $candidate->telefone);
                    return strlen($dbPhone) >= 10 && $dbPhone === $phoneDigits;
                });

                if ($matched->count() === 1) {
                    $user = $matched->first();
                }
            }
        }

        if (! $user) {
            RateLimiter::hit($this->throttleKey());
            RateLimiter::hit($this->ipThrottleKey());

            throw ValidationException::withMessages([
                'cpf' => $isPassport
                    ? 'Passaporte ou WhatsApp/telefone inválidos, ou conta não habilitada para acesso rápido.'
                    : 'CPF ou WhatsApp/telefone inválidos, ou conta não habilitada para acesso rápido. Se for organizador, entre com e-mail e senha.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        RateLimiter::clear($this->ipThrottleKey());

        Auth::login($user, $this->boolean('remember'));
    }

    /**
     * Garante limite de tentativas contra força bruta.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)
            && ! RateLimiter::tooManyAttempts($this->ipThrottleKey(), 20)) {
            return;
        }

        event(new Lockout($this));

        $seconds = max(
            RateLimiter::availableIn($this->throttleKey()),
            RateLimiter::availableIn($this->ipThrottleKey())
        );

        throw ValidationException::withMessages([
            'cpf' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        $rawDoc = $this->string('cpf')->toString();
        $keyDoc = $this->isPassaporte()
            ? $this->normalizePassport($rawDoc)
            : User::normalizeCpf($rawDoc);

        return 'atleta-login:' . Str::transliterate($keyDoc) . '|' . $this->ip();
    }

    public function ipThrottleKey(): string
    {
        return 'atleta-login-ip:' . $this->ip();
    }
}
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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cpf' => [
                'required',
                'string',
                'max:18',
                function ($attribute, $value, $fail) {
                    if (strlen(User::normalizeCpf($value)) !== 11) {
                        $fail('Informe um CPF válido com 11 dígitos.');
                    }
                },
            ],
            'telefone' => [
                'required',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $len = strlen(User::normalizePhone($value));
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
            'cpf.required' => 'Informe o seu CPF.',
            'telefone.required' => 'Informe o seu WhatsApp / Telefone.',
        ];
    }

    /**
     * Autentica um atleta (role cliente) por CPF e Telefone normalizados.
     * Estruturado para receber etapa de OTP via WhatsApp no futuro.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $cpfDigits = User::normalizeCpf($this->string('cpf')->toString());
        $phoneDigits = User::normalizePhone($this->string('telefone')->toString());

        $user = null;

        if (strlen($cpfDigits) === 11 && strlen($phoneDigits) >= 10) {
            $candidates = User::where('role', 'cliente')
                ->whereNotNull('cpf')
                ->whereNotNull('telefone')
                ->where('cpf', '!=', '')
                ->where('telefone', '!=', '')
                ->whereRaw("REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), ' ', '') = ?", [$cpfDigits])
                ->get();

            $matched = $candidates->filter(function (User $candidate) use ($phoneDigits) {
                $dbPhone = User::normalizePhone($candidate->telefone);
                return strlen($dbPhone) >= 10 && $dbPhone === $phoneDigits;
            });

            if ($matched->count() === 1) {
                $user = $matched->first();
            }
        }

        if (! $user) {
            RateLimiter::hit($this->throttleKey());
            RateLimiter::hit($this->ipThrottleKey());

            throw ValidationException::withMessages([
                'cpf' => 'CPF ou WhatsApp/telefone inválidos, ou conta não habilitada para acesso rápido. Se for organizador ou usar passaporte, entre com e-mail e senha.',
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
        return 'atleta-login:' . Str::transliterate(User::normalizeCpf($this->string('cpf')->toString())) . '|' . $this->ip();
    }

    public function ipThrottleKey(): string
    {
        return 'atleta-login-ip:' . $this->ip();
    }
}

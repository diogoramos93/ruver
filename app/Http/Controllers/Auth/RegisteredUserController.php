<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],

            // Valida CPF (11 dígitos e unicidade ignorando máscara) e Passaporte
            'cpf' => [
                'required_without:passaporte',
                'nullable',
                'string',
                'max:18',
                function ($attribute, $value, $fail) {
                    $digits = User::normalizeCpf($value);
                    if (strlen($digits) !== 11) {
                        $fail('Informe um CPF válido com 11 dígitos.');
                        return;
                    }

                    $exists = User::whereRaw("REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), ' ', '') = ?", [$digits])->exists();
                    if ($exists) {
                        $fail('Este CPF já está cadastrado em nosso sistema.');
                    }
                },
            ],
            'passaporte' => ['required_without:cpf', 'nullable', 'string', 'max:30', 'unique:'.User::class],

            'data_nascimento' => ['required', 'date'],
            'telefone' => [
                'required',
                'string',
                'max:20',
                function ($attribute, $value, $fail) use ($request) {
                    $digits = preg_replace('/\D/', '', (string) $value);
                    $minDigits = $request->filled('cpf') ? 10 : 8;
                    if (strlen($digits) < $minDigits) {
                        $fail('Informe um número de WhatsApp / Telefone válido com DDD.');
                    }
                },
            ],
        ], [
            // Mensagens personalizadas de erro
            'cpf.required_without' => 'Você precisa informar o CPF ou o Passaporte.',
            'passaporte.required_without' => 'Você precisa informar o Passaporte ou o CPF.',
            'passaporte.unique' => 'Este Passaporte já está cadastrado em nosso sistema.',
            'telefone.required' => 'O campo WhatsApp / Telefone é obrigatório.',
        ]);

        $cpfDigits = User::normalizeCpf($request->cpf);
        $cpfFormatado = $cpfDigits !== '' ? User::formatCpf($cpfDigits) : null;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'cliente', // <-- Mantido do seu original
            'cpf' => $cpfFormatado,
            'passaporte' => $request->passaporte ? trim($request->passaporte) : null,
            'data_nascimento' => $request->data_nascimento,
            'telefone' => trim($request->telefone),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false)); // <-- Mantido do seu original
    }
}

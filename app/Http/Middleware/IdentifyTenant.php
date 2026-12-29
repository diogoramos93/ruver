<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Organizer;

class IdentifyTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        // Evita consulta duplicada se o middleware rodar mais de uma vez na mesma requisição
        if (app()->bound('currentOrganizer')) {
            if (!$request->has('currentOrganizer')) {
                $request->merge(['currentOrganizer' => app('currentOrganizer')]);
            }
            return $next($request);
        }

        // Pega o host atual em minúsculas (ex: ingressosdajoao.com.br ou www.ingressosdajoao.com.br)
        $host = strtolower($request->getHost());

        // Remove a porta se estiver rodando em ambiente de desenvolvimento (ex: localhost:8000)
        $hostWithoutPort = explode(':', $host)[0];

        // Gera também as variantes com e sem "www."
        $hostNoWww = preg_replace('/^www\./', '', $hostWithoutPort);
        $hostWithWww = 'www.' . $hostNoWww;

        $candidatos = array_values(array_unique(array_filter([
            $hostWithoutPort,
            $host,
            $hostNoWww,
            $hostWithWww,
        ])));

        // Busca no banco se existe algum organizador com esse domínio cadastrado
        $organizer = Organizer::where(function ($query) use ($candidatos) {
            foreach ($candidatos as $i => $dominio) {
                if ($i === 0) {
                    $query->whereRaw('LOWER(dominio) = ?', [$dominio]);
                } else {
                    $query->orWhereRaw('LOWER(dominio) = ?', [$dominio]);
                }
            }
        })->first();

        if ($organizer) {
            // Se encontrou, injeta o organizador na requisição para usarmos em qualquer lugar
            app()->instance('currentOrganizer', $organizer);
            $request->merge(['currentOrganizer' => $organizer]);
        }

        return $next($request);
    }
}
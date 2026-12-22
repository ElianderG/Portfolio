<?php

namespace App\Services\Labirinto;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class VerificadorGoogle
{
    private const URL_CHAVES = 'https://www.googleapis.com/oauth2/v3/certs';

    private const EMISSORES = ['accounts.google.com', 'https://accounts.google.com'];

    public function verificar(?string $token): ?string
    {
        $clientIds = config('services.labirinto.google_client_ids');
        if (! is_string($token) || $token === '' || $clientIds === []) {
            return null;
        }

        $partes = explode('.', $token);
        if (count($partes) !== 3) {
            return null;
        }

        $cabecalho = $this->json($partes[0]);
        $dados = $this->json($partes[1]);
        if (! is_array($cabecalho) || ! is_array($dados) || ($cabecalho['alg'] ?? null) !== 'RS256') {
            return null;
        }

        $chave = $this->chave($cabecalho['kid'] ?? null);
        if ($chave === null) {
            return null;
        }

        $assinatura = $this->base64UrlDecode($partes[2]);
        $ok = openssl_verify($partes[0].'.'.$partes[1], $assinatura, $chave, OPENSSL_ALGO_SHA256) === 1;
        $vale = $ok
            && in_array($dados['iss'] ?? null, self::EMISSORES, true)
            && in_array($dados['aud'] ?? null, $clientIds, true)
            && isset($dados['exp']) && (int) $dados['exp'] > time()
            && isset($dados['sub']) && is_string($dados['sub']) && $dados['sub'] !== '';

        return $vale ? $dados['sub'] : null;
    }

    private function chave(mixed $kid): ?string
    {
        if (! is_string($kid) || $kid === '') {
            return null;
        }

        $chaves = Cache::remember('labirinto.google.certs', 3600, function () {
            $resposta = Http::connectTimeout(3)->timeout(10)->get(self::URL_CHAVES);
            if (! $resposta->successful()) {
                return [];
            }

            return $resposta->json('keys') ?? [];
        });

        foreach ($chaves as $jwk) {
            if (($jwk['kid'] ?? null) === $kid) {
                return $this->pemDaJwk($jwk);
            }
        }

        Cache::forget('labirinto.google.certs');

        return null;
    }

    /** @param  array<string, mixed>  $jwk */
    private function pemDaJwk(array $jwk): ?string
    {
        if (! isset($jwk['n'], $jwk['e']) || ! is_string($jwk['n']) || ! is_string($jwk['e'])) {
            return null;
        }

        $modulo = $this->base64UrlDecode($jwk['n']);
        $expoente = $this->base64UrlDecode($jwk['e']);
        $modulo = ltrim($modulo, "\x00");
        if ($modulo !== '' && (ord($modulo[0]) & 0x80) !== 0) {
            $modulo = "\x00".$modulo;
        }

        $rsa = $this->derSequence($this->derInteger($modulo).$this->derInteger($expoente));
        $algoritmo = hex2bin('300d06092a864886f70d0101010500');
        $bits = "\x03".$this->derTamanho(strlen($rsa) + 1)."\x00".$rsa;
        $der = $this->derSequence($algoritmo.$bits);

        return "-----BEGIN PUBLIC KEY-----\n".chunk_split(base64_encode($der), 64, "\n")."-----END PUBLIC KEY-----\n";
    }

    private function derSequence(string $conteudo): string
    {
        return "\x30".$this->derTamanho(strlen($conteudo)).$conteudo;
    }

    private function derInteger(string $bytes): string
    {
        if ($bytes !== '' && (ord($bytes[0]) & 0x80) !== 0) {
            $bytes = "\x00".$bytes;
        }

        return "\x02".$this->derTamanho(strlen($bytes)).$bytes;
    }

    private function derTamanho(int $tamanho): string
    {
        if ($tamanho < 128) {
            return chr($tamanho);
        }

        $bytes = ltrim(pack('N', $tamanho), "\x00");

        return chr(0x80 | strlen($bytes)).$bytes;
    }

    /** @return array<string, mixed>|null */
    private function json(string $parte): ?array
    {
        $json = json_decode($this->base64UrlDecode($parte), true);

        return is_array($json) ? $json : null;
    }

    private function base64UrlDecode(string $texto): string
    {
        $resto = strlen($texto) % 4;
        if ($resto > 0) {
            $texto .= str_repeat('=', 4 - $resto);
        }

        return (string) base64_decode(strtr($texto, '-_', '+/'), true);
    }
}

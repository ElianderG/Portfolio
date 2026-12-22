<?php

namespace Tests\Unit\Services;

use App\Services\Labirinto\VerificadorGoogle;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class VerificadorGoogleTest extends TestCase
{
    public function test_accepts_valid_google_token_and_rejects_wrong_audience(): void
    {
        Http::preventStrayRequests();

        $cnf = 'C:\\Users\\Eliander\\.config\\herd\\openssl.cnf';
        $chave = openssl_pkey_new([
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
            'config' => $cnf,
        ]);
        $this->assertNotFalse($chave);
        $detalhes = openssl_pkey_get_details($chave);
        $jwk = [
            'kty' => 'RSA',
            'kid' => 'k1',
            'n' => rtrim(strtr(base64_encode($detalhes['rsa']['n']), '+/', '-_'), '='),
            'e' => rtrim(strtr(base64_encode($detalhes['rsa']['e']), '+/', '-_'), '='),
        ];

        Http::fake([
            'https://www.googleapis.com/oauth2/v3/certs' => Http::response(['keys' => [$jwk]], 200),
        ]);

        config(['services.labirinto.google_client_ids' => ['cliente-de-teste']]);

        $bom = $this->assinar($chave, ['aud' => 'cliente-de-teste']);
        $ruim = $this->assinar($chave, ['aud' => 'outro']);

        $verificador = new VerificadorGoogle;
        $this->assertSame('42', $verificador->verificar($bom));
        $this->assertNull($verificador->verificar($ruim));
    }

    /** @param  array<string, mixed>  $extra */
    private function assinar(\OpenSSLAsymmetricKey $chave, array $extra): string
    {
        $cabecalho = $this->b64(['alg' => 'RS256', 'kid' => 'k1']);
        $dados = $this->b64([
            'sub' => '42',
            'aud' => 'cliente-de-teste',
            'iss' => 'https://accounts.google.com',
            'exp' => time() + 600,
            ...$extra,
        ]);
        $base = $cabecalho.'.'.$dados;
        openssl_sign($base, $assinatura, $chave, OPENSSL_ALGO_SHA256);

        return $base.'.'.$this->b64raw($assinatura);
    }

    /** @param  array<string, mixed>  $dados */
    private function b64(array $dados): string
    {
        return $this->b64raw(json_encode($dados));
    }

    private function b64raw(string $texto): string
    {
        return rtrim(strtr(base64_encode($texto), '+/', '-_'), '=');
    }
}

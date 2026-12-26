<?php

namespace App\Http\Controllers\OAuth;

use App\Http\Controllers\Controller;
use App\Models\OAuthClient;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Passport\RefreshToken;
use Laravel\Passport\Token;
use Lcobucci\JWT\Encoding\JoseEncoder;
use Lcobucci\JWT\Token\Parser;
use Throwable;

class RevokeController extends Controller
{
    public function revoke(Request $request): JsonResponse
    {
        $tokenInput = trim((string) $request->input('token', ''));
        $clientId = $request->input('client_id') ?? $request->getUser();
        $clientSecret = $request->input('client_secret') ?? $request->getPassword();

        if ($tokenInput === '' || empty($clientId)) {
            return response()->json([
                'error' => 'invalid_request',
                'error_description' => 'Parameter token dan client_id wajib disertakan.',
            ], 400);
        }

        $client = OAuthClient::find($clientId);
        if (! $client || ! $client->isActive()) {
            return response()->json([
                'error' => 'invalid_client',
                'error_description' => 'OAuth client tidak ditemukan atau nonaktif.',
            ], 401);
        }

        if ($client->confidential() && ! hash_equals((string) $client->secret, (string) $clientSecret)) {
            return response()->json([
                'error' => 'invalid_client',
                'error_description' => 'Client secret tidak valid.',
            ], 401);
        }

        $tokenId = $this->extractTokenId($tokenInput);

        $accessToken = Token::query()
            ->where('id', $tokenId)
            ->where('client_id', $client->id)
            ->first();

        if ($accessToken) {
            $accessToken->revoke();
            RefreshToken::where('access_token_id', $accessToken->id)->update(['revoked' => true]);

            AuditLogger::tokenRevoked($accessToken->user_id, $client->id, [
                'token_id' => $accessToken->id,
                'source' => 'oauth_revoke_endpoint',
            ]);
        } else {
            $refreshToken = RefreshToken::where('id', $tokenInput)->first();
            if ($refreshToken) {
                $linkedAccess = Token::where('id', $refreshToken->access_token_id)
                    ->where('client_id', $client->id)
                    ->first();

                if ($linkedAccess) {
                    $refreshToken->revoke();
                    $linkedAccess->revoke();

                    AuditLogger::tokenRevoked($linkedAccess->user_id, $client->id, [
                        'refresh_token_id' => $refreshToken->id,
                        'token_id' => $linkedAccess->id,
                        'source' => 'oauth_revoke_endpoint',
                    ]);
                }
            }
        }

        // Per RFC 7009, return 200 OK even if the token was already invalid/revoked
        return response()->json(['revoked' => true]);
    }

    protected function extractTokenId(string $token): string
    {
        if (substr_count($token, '.') === 2) {
            try {
                $parsed = (new Parser(new JoseEncoder))->parse($token);
                $jti = $parsed->claims()->get('jti');
                if (is_string($jti) && $jti !== '') {
                    return $jti;
                }
            } catch (Throwable) {
                // Fall back to raw token string
            }
        }

        return $token;
    }
}


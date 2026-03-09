<?php

namespace App\Service;

use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\Multipart\FormDataPart;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Psr\Log\LoggerInterface;

class YousignService
{
    private const API_BASE_URL = 'https://api.yousign.app/v3';
    private const SANDBOX_API_BASE_URL = 'https://api-sandbox.yousign.app/v3';

    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly LoggerInterface $logger,
        private readonly string $yousignApiKey,
        private readonly bool $yousignSandboxMode = true
    ) {
    }

    /**
     * Crée une demande de signature Yousign
     */
    public function createSignatureRequest(
        string $documentName,
        string $documentContent, // Base64
        array $signers,
        ?string $webhookUrl = null
    ): array {
        try {
            $baseUrl = $this->yousignSandboxMode ? self::SANDBOX_API_BASE_URL : self::API_BASE_URL;

            // Étape 1 : Créer la signature request (vide)
            $signatureRequestData = [
                'name' => $documentName,
                'delivery_mode' => 'email',
                'timezone' => 'Europe/Paris',
            ];

            if ($webhookUrl) {
                $signatureRequestData['webhook_url'] = $webhookUrl;
            }

            $this->logger->info('Creating signature request', [
                'name' => $documentName,
                'base_url' => $baseUrl,
            ]);

            $response = $this->httpClient->request('POST', $baseUrl . '/signature_requests', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->yousignApiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => $signatureRequestData,
            ]);

            $signatureRequest = $response->toArray();
            $signatureRequestId = $signatureRequest['id'];

            $this->logger->info('Signature request created', [
                'signature_request_id' => $signatureRequestId,
                'status' => $signatureRequest['status'] ?? 'unknown',
            ]);

            // Étape 2 : Upload le document
            $uploadUrl = $baseUrl . '/signature_requests/' . $signatureRequestId . '/documents';
            
            $this->logger->info('Uploading document', [
                'url' => $uploadUrl,
                'signature_request_id' => $signatureRequestId,
            ]);

            $formData = new FormDataPart([
                'nature' => 'signable_document',
                'file' => new DataPart(
                    base64_decode($documentContent),
                    $documentName,
                    'application/pdf'
                ),
            ]);

            $documentResponse = $this->httpClient->request(
                'POST',
                $uploadUrl,
                [
                    'headers' => array_merge(
                        ['Authorization' => 'Bearer ' . $this->yousignApiKey],
                        $formData->getPreparedHeaders()->toArray()
                    ),
                    'body' => $formData->bodyToString(),
                ]
            );

            $document = $documentResponse->toArray();
            $documentId = $document['id'];

            $this->logger->info('Document uploaded', [
                'document_id' => $documentId,
            ]);

            // Étape 3 : Ajouter les signataires avec leurs champs de signature
            $signerIds = [];
            foreach ($signers as $index => $signer) {
                $signerResponse = $this->httpClient->request(
                    'POST',
                    $baseUrl . '/signature_requests/' . $signatureRequestId . '/signers',
                    [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $this->yousignApiKey,
                            'Content-Type' => 'application/json',
                        ],
                        'json' => [
                            'info' => [
                                'first_name' => $signer['firstName'],
                                'last_name' => $signer['lastName'],
                                'email' => $signer['email'],
                                'locale' => $signer['locale'] ?? 'fr',
                            ],
                            'signature_level' => 'electronic_signature',
                            'signature_authentication_mode' => 'otp_email',
                            'fields' => [
                                [
                                    'document_id' => $documentId,
                                    'type' => 'signature',
                                    'page' => $signer['signaturePage'] ?? 1,
                                    'x' => $signer['signatureX'] ?? 100,
                                    'y' => $signer['signatureY'] ?? (200 + ($index * 100)),
                                    'width' => 150,
                                    'height' => 50,
                                ],
                            ],
                        ],
                    ]
                );

                $signerData = $signerResponse->toArray();
                $signerId = $signerData['id'];
                $signerIds[] = $signerId;

                $this->logger->info('Signer added with signature field', [
                    'signer_id' => $signerId,
                    'email' => $signer['email'],
                    "signatureX" => $signer['signatureX'] ?? 3852,
                    "signatureY" => $signer['signatureY'] ?? 8175,
                ]);
            }

            // Étape 4 : Activer la signature request (envoie les emails)
            $this->httpClient->request(
                'POST',
                $baseUrl . '/signature_requests/' . $signatureRequestId . '/activate',
                [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $this->yousignApiKey,
                    ],
                ]
            );

            $this->logger->info('Signature request activated', [
                'signature_request_id' => $signatureRequestId,
            ]);

            return [
                'success' => true,
                'signatureRequestId' => $signatureRequestId,
                'documentId' => $documentId,
                'signerIds' => $signerIds,
            ];

        } catch (\Symfony\Contracts\HttpClient\Exception\HttpExceptionInterface $e) {
            $statusCode = $e->getResponse()->getStatusCode();
            $responseBody = $e->getResponse()->getContent(false);
            
            $this->logger->error('HTTP Error creating signature request', [
                'status_code' => $statusCode,
                'error' => $e->getMessage(),
                'response' => $responseBody,
            ]);

            throw new \RuntimeException('Erreur HTTP lors de la création de la demande de signature: ' . $e->getMessage());
        } catch (\Exception $e) {
            $this->logger->error('Error creating signature request', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw new \RuntimeException('Erreur lors de la création de la demande de signature: ' . $e->getMessage());
        }
    }

    /**
     * Récupère le statut d'une signature request
     */
    public function getSignatureRequestStatus(string $signatureRequestId): array
    {
        try {
            $baseUrl = $this->yousignSandboxMode ? self::SANDBOX_API_BASE_URL : self::API_BASE_URL;

            $response = $this->httpClient->request('GET', $baseUrl . '/signature_requests/' . $signatureRequestId, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->yousignApiKey,
                ],
            ]);

            return $response->toArray();

        } catch (\Exception $e) {
            $this->logger->error('Error getting signature request status', [
                'signature_request_id' => $signatureRequestId,
                'error' => $e->getMessage(),
            ]);

            throw new \RuntimeException('Erreur lors de la récupération du statut: ' . $e->getMessage());
        }
    }

    /**
     * Télécharge le document signé
     */
    public function downloadSignedDocument(string $signatureRequestId): string
    {
        try {
            $baseUrl = $this->yousignSandboxMode ? self::SANDBOX_API_BASE_URL : self::API_BASE_URL;

            $response = $this->httpClient->request('GET', $baseUrl . '/signature_requests/' . $signatureRequestId . '/documents/download', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->yousignApiKey,
                ],
            ]);

            return $response->getContent(); // Retourne le PDF en binaire

        } catch (\Exception $e) {
            $this->logger->error('Error downloading signed document', [
                'signature_request_id' => $signatureRequestId,
                'error' => $e->getMessage(),
            ]);

            throw new \RuntimeException('Erreur lors du téléchargement du document: ' . $e->getMessage());
        }
    }

    /**
     * Vérifie la signature du webhook Yousign
     */
    public function verifyWebhookSignature(string $payload, string $signature, string $secret): bool
    {
        $expectedSignature = hash_hmac('sha256', $payload, $secret);
        return hash_equals($expectedSignature, $signature);
    }
}

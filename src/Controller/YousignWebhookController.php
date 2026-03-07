<?php

namespace App\Controller;

use App\Repository\RequestRepository;
use App\Service\SignatureWorkflowService;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request as HttpRequest;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Contrôleur pour gérer les webhooks de Yousign
 */
class YousignWebhookController extends AbstractController
{
    public function __construct(
        private readonly RequestRepository $requestRepository,
        private readonly SignatureWorkflowService $signatureWorkflow,
        private readonly LoggerInterface $logger,
        private readonly string $yousignWebhookSecret
    ) {
    }

    /**
     * Endpoint webhook pour recevoir les notifications de Yousign
     */
    #[Route('/api/webhooks/yousign', name: 'webhook_yousign', methods: ['POST'])]
    public function handleYousignWebhook(HttpRequest $httpRequest): JsonResponse
    {
        try {
            // 1. Récupérer le payload
            $payload = $httpRequest->getContent();
            $signature = $httpRequest->headers->get('X-Yousign-Signature');

            $this->logger->info('Webhook Yousign received', [
                'signature' => $signature,
                'payload_length' => strlen($payload),
            ]);

            // 2. Vérifier la signature (sécurité)
            if ($signature && !$this->verifyWebhookSignature($payload, $signature)) {
                $this->logger->warning('Invalid webhook signature');
                
                return $this->json([
                    'success' => false,
                    'message' => 'Invalid signature'
                ], Response::HTTP_UNAUTHORIZED);
            }

            // 3. Décoder le payload JSON
            $data = json_decode($payload, true);

            if (!$data) {
                $this->logger->error('Invalid JSON payload');
                
                return $this->json([
                    'success' => false,
                    'message' => 'Invalid JSON'
                ], Response::HTTP_BAD_REQUEST);
            }

            $this->logger->info('Webhook data decoded', [
                'event_type' => $data['event_type'] ?? 'unknown',
                'data_keys' => array_keys($data),
            ]);

            // 4. Traiter l'événement selon son type
            $eventType = $data['event_type'] ?? null;
            
            switch ($eventType) {
                case 'signature_request.started':
                    return $this->handleSignatureStarted($data);
                    
                case 'signature_request.signed':
                    return $this->handleSignatureSigned($data);
                    
                case 'signature_request.done':
                    return $this->handleSignatureDone($data);
                    
                case 'signature_request.declined':
                    return $this->handleSignatureDeclined($data);
                    
                case 'signature_request.expired':
                    return $this->handleSignatureExpired($data);
                    
                case 'signer.signed':
                    return $this->handleSignerSigned($data);
                    
                default:
                    $this->logger->info('Unhandled webhook event type', [
                        'event_type' => $eventType,
                    ]);
                    
                    return $this->json([
                        'success' => true,
                        'message' => 'Event acknowledged but not processed'
                    ]);
            }

        } catch (\Exception $e) {
            $this->logger->error('Error processing webhook', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // On retourne 200 pour éviter que Yousign ne réessaie indéfiniment
            return $this->json([
                'success' => false,
                'message' => 'Error processing webhook'
            ], Response::HTTP_OK);
        }
    }

    /**
     * Signature request démarrée
     */
    private function handleSignatureStarted(array $data): JsonResponse
    {
        $signatureRequestId = $data['signature_request']['id'] ?? null;

        $this->logger->info('Signature request started', [
            'signature_request_id' => $signatureRequestId,
        ]);

        // Trouver la Request correspondante
        $request = $this->findRequestByYousignId($signatureRequestId);

        if ($request) {
            $request->setYousignStatus('ongoing');
            $this->signatureWorkflow->updateSignatureStatus($request);
        }

        return $this->json(['success' => true]);
    }

    /**
     * Une personne a signé
     */
    private function handleSignerSigned(array $data): JsonResponse
    {
        $signatureRequestId = $data['signature_request']['id'] ?? null;
        $signerEmail = $data['signer']['info']['email'] ?? null;

        $this->logger->info('Signer signed', [
            'signature_request_id' => $signatureRequestId,
            'signer_email' => $signerEmail,
        ]);

        return $this->json(['success' => true]);
    }

    /**
     * Toutes les parties ont signé (mais document pas encore finalisé)
     */
    private function handleSignatureSigned(array $data): JsonResponse
    {
        $signatureRequestId = $data['signature_request']['id'] ?? null;

        $this->logger->info('All signatures collected', [
            'signature_request_id' => $signatureRequestId,
        ]);

        return $this->json(['success' => true]);
    }

    /**
     * Signature complète et document finalisé
     */
    private function handleSignatureDone(array $data): JsonResponse
    {
        $signatureRequestId = $data['signature_request']['id'] ?? null;

        $this->logger->info('Signature completed', [
            'signature_request_id' => $signatureRequestId,
        ]);

        // Trouver la Request correspondante
        $request = $this->findRequestByYousignId($signatureRequestId);

        if ($request) {
            // Mettre à jour le statut
            $this->signatureWorkflow->updateSignatureStatus($request);
            
            // Télécharger et stocker le document signé
            $this->signatureWorkflow->downloadAndStoreSignedDocument($request);

            $this->logger->info('Request updated to SIGNED status', [
                'request_id' => $request->getId(),
            ]);
        }

        return $this->json(['success' => true]);
    }

    /**
     * Signature refusée/déclinée
     */
    private function handleSignatureDeclined(array $data): JsonResponse
    {
        $signatureRequestId = $data['signature_request']['id'] ?? null;
        $reason = $data['reason'] ?? 'Unknown reason';

        $this->logger->warning('Signature declined', [
            'signature_request_id' => $signatureRequestId,
            'reason' => $reason,
        ]);

        // Trouver la Request correspondante
        $request = $this->findRequestByYousignId($signatureRequestId);

        if ($request) {
            $request->setYousignStatus('declined');
            // On pourrait remettre le statut à ACCEPTED pour permettre un nouvel envoi
            // $request->setRequestStatus(RequestStatus::ACCEPTED);
            
            $this->signatureWorkflow->updateSignatureStatus($request);
        }

        return $this->json(['success' => true]);
    }

    /**
     * Signature expirée
     */
    private function handleSignatureExpired(array $data): JsonResponse
    {
        $signatureRequestId = $data['signature_request']['id'] ?? null;

        $this->logger->warning('Signature expired', [
            'signature_request_id' => $signatureRequestId,
        ]);

        // Trouver la Request correspondante
        $request = $this->findRequestByYousignId($signatureRequestId);

        if ($request) {
            $request->setYousignStatus('expired');
            $this->signatureWorkflow->updateSignatureStatus($request);
        }

        return $this->json(['success' => true]);
    }

    /**
     * Trouve une Request par son ID de signature Yousign
     */
    private function findRequestByYousignId(?string $signatureRequestId): ?\App\Entity\Request
    {
        if (!$signatureRequestId) {
            return null;
        }

        $request = $this->requestRepository->findOneBy([
            'yousignSignatureRequestId' => $signatureRequestId
        ]);

        if (!$request) {
            $this->logger->warning('Request not found for Yousign signature ID', [
                'signature_request_id' => $signatureRequestId,
            ]);
        }

        return $request;
    }

    /**
     * Vérifie la signature du webhook
     */
    private function verifyWebhookSignature(string $payload, string $signature): bool
    {
        if (!$this->yousignWebhookSecret) {
            $this->logger->warning('No webhook secret configured, skipping signature verification');
            return true; // En dev, on peut accepter sans vérification
        }

        $expectedSignature = hash_hmac('sha256', $payload, $this->yousignWebhookSecret);
        
        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Endpoint de test pour simuler un webhook (uniquement en dev)
     */
    #[Route('/api/webhooks/yousign/test', name: 'webhook_yousign_test', methods: ['POST'])]
    public function testWebhook(HttpRequest $httpRequest): JsonResponse
    {
        if ($_ENV['APP_ENV'] !== 'dev') {
            return $this->json([
                'success' => false,
                'message' => 'Test endpoint only available in dev mode'
            ], Response::HTTP_FORBIDDEN);
        }

        $requestId = $httpRequest->request->get('request_id');
        $eventType = $httpRequest->request->get('event_type', 'signature_request.done');

        if (!$requestId) {
            return $this->json([
                'success' => false,
                'message' => 'request_id is required'
            ], Response::HTTP_BAD_REQUEST);
        }

        $request = $this->requestRepository->find($requestId);

        if (!$request) {
            return $this->json([
                'success' => false,
                'message' => 'Request not found'
            ], Response::HTTP_NOT_FOUND);
        }

        // Simuler un payload Yousign
        $payload = [
            'event_type' => $eventType,
            'signature_request' => [
                'id' => $request->getYousignSignatureRequestId(),
                'status' => 'done',
            ],
        ];

        // Appeler le handler
        $testRequest = new HttpRequest(
            [],
            [],
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode($payload)
        );

        return $this->handleYousignWebhook($testRequest);
    }
}

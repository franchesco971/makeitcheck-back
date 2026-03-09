<?php

namespace App\Controller;

use App\Enum\RequestStatus;
use App\Repository\RequestRepository;
use App\Service\ContractPdfGeneratorService;
use App\Service\YousignService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SignatureController extends AbstractController
{
    public function __construct(
        private readonly YousignService $yousignService,
        private readonly ContractPdfGeneratorService $pdfGenerator,
        private readonly EntityManagerInterface $entityManager,
        private readonly RequestRepository $requestRepository,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Envoie un contrat pour signature électronique
     */
    public function sendForSignature(int $id): JsonResponse
    {
        try {
            // Récupérer la request
            $request = $this->requestRepository->find($id);

            if (!$request) {
                return $this->json([
                    'success' => false,
                    'message' => 'Demande introuvable'
                ], Response::HTTP_NOT_FOUND);
            }

            // Vérifier que la request est acceptée
            if ($request->getRequestStatus() !== RequestStatus::ACCEPTED) {
                return $this->json([
                    'success' => false,
                    'message' => 'La demande doit être acceptée avant d\'envoyer pour signature'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Vérifier que la signature n'a pas déjà été envoyée
            if ($request->getYousignSignatureRequestId()) {
                return $this->json([
                    'success' => false,
                    'message' => 'Une demande de signature a déjà été envoyée pour ce contrat'
                ], Response::HTTP_BAD_REQUEST);
            }

            $contract = $request->getContract();
            $project = $contract->getProject();
            $applicant = $project->getApplicant();
            $provider = $request->getProvider();

            $this->logger->info('Starting signature process', [
                'request_id' => $id,
                'applicant_id' => $applicant->getId(),
                'provider_id' => $provider->getId(),
            ]);

            // 1. Générer le PDF du contrat
            $this->logger->info('Generating contract PDF');
            $pdfResult = $this->pdfGenerator->generateContractPdf($request);
            $pdfBase64 = $pdfResult['content'];
            $signaturePage = $pdfResult['signaturePage'];

            // 2. Préparer les signataires
            $signers = [
                [
                    'firstName' => $applicant->getFirstName(),
                    'lastName' => $applicant->getLastName(),
                    'email' => $applicant->getEmail(),
                    'signaturePage' => $signaturePage,
                    'signatureX' => 70,
                    'signatureY' => 185,
                ],
                [
                    'firstName' => $provider->getFirstName(),
                    'lastName' => $provider->getLastName(),
                    'email' => $provider->getEmail(),
                    'signaturePage' => $signaturePage,
                    'signatureX' => 345,
                    'signatureY' => 185,
                ],
            ];


            // 3. Créer la demande de signature Yousign
            $documentName = sprintf(
                'Contrat_%s_%s_REQUEST_%d.pdf',
                $applicant->getLastName(),
                $provider->getLastName(),
                $request->getId()
            );

            // URL du webhook (à adapter selon votre configuration)
            $webhookUrl = $this->getParameter('kernel.project_dir') . '/api/webhooks/yousign';
            if ($_ENV['APP_ENV'] === 'dev') {
                // En développement, vous pouvez utiliser ngrok ou un service similaire
                $webhookUrl = null; // Ou votre URL ngrok
            }

            $this->logger->info('signature controller : Creating Yousign signature request', [
                'document_name' => $documentName,
            ]);

            $yousignResponse = $this->yousignService->createSignatureRequest(
                $documentName,
                $pdfBase64,
                $signers,
                $webhookUrl
            );

            // 4. Mettre à jour la request avec les infos Yousign
            $request->setYousignSignatureRequestId($yousignResponse['signatureRequestId']);
            $request->setYousignDocumentId($yousignResponse['documentId']);
            $request->setYousignStatus('ongoing');
            $request->setRequestStatus(RequestStatus::PENDING_SIGNATURE);

            $this->entityManager->flush();

            $this->logger->info('Signature request sent successfully', [
                'request_id' => $id,
                'yousign_signature_request_id' => $yousignResponse['signatureRequestId'],
            ]);

            return $this->json([
                'success' => true,
                'message' => 'Le contrat a été envoyé pour signature. Les parties vont recevoir un email.',
                'data' => [
                    'requestId' => $request->getId(),
                    'yousignSignatureRequestId' => $yousignResponse['signatureRequestId'],
                    'status' => RequestStatus::PENDING_SIGNATURE->label(),
                ]
            ]);

        } catch (\Exception $e) {
            $this->logger->error('Error sending contract for signature', [
                'request_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi du contrat pour signature: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Récupère le statut d'une signature
     */
    #[Route('/requests/{id}/signature-status', name: 'request_signature_status', methods: ['GET'])]
    public function getSignatureStatus(int $id): JsonResponse
    {
        try {
            $request = $this->requestRepository->find($id);

            if (!$request) {
                return $this->json([
                    'success' => false,
                    'message' => 'Demande introuvable'
                ], Response::HTTP_NOT_FOUND);
            }

            $yousignSignatureRequestId = $request->getYousignSignatureRequestId();

            if (!$yousignSignatureRequestId) {
                return $this->json([
                    'success' => false,
                    'message' => 'Aucune demande de signature en cours pour ce contrat'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Récupérer le statut depuis Yousign
            $yousignStatus = $this->yousignService->getSignatureRequestStatus($yousignSignatureRequestId);

            // Mettre à jour le statut local
            $request->setYousignStatus($yousignStatus['status'] ?? 'unknown');
            $this->entityManager->flush();

            return $this->json([
                'success' => true,
                'data' => [
                    'requestId' => $request->getId(),
                    'yousignStatus' => $yousignStatus['status'] ?? 'unknown',
                    'requestStatus' => $request->getRequestStatus()->label(),
                    'signedAt' => $request->getSignedAt()?->format('Y-m-d H:i:s'),
                    'signedDocumentUrl' => $request->getSignedDocumentUrl(),
                ]
            ]);

        } catch (\Exception $e) {
            $this->logger->error('Error getting signature status', [
                'request_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return $this->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du statut: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Télécharge le document signé
     */
    #[Route('/requests/{id}/signed-document', name: 'request_signed_document', methods: ['GET'])]
    public function downloadSignedDocument(int $id): Response
    {
        try {
            $request = $this->requestRepository->find($id);

            if (!$request) {
                return $this->json([
                    'success' => false,
                    'message' => 'Demande introuvable'
                ], Response::HTTP_NOT_FOUND);
            }

            // Vérifier que le contrat est signé
            if ($request->getRequestStatus() !== RequestStatus::SIGNED) {
                return $this->json([
                    'success' => false,
                    'message' => 'Le contrat n\'est pas encore signé'
                ], Response::HTTP_BAD_REQUEST);
            }

            $yousignSignatureRequestId = $request->getYousignSignatureRequestId();

            if (!$yousignSignatureRequestId) {
                return $this->json([
                    'success' => false,
                    'message' => 'Aucune demande de signature trouvée'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Télécharger le document depuis Yousign
            $pdfContent = $this->yousignService->downloadSignedDocument($yousignSignatureRequestId);

            $contract = $request->getContract();
            $project = $contract->getProject();
            $filename = sprintf(
                'Contrat_Signe_%s_REQUEST_%d.pdf',
                $project->getTitle(),
                $request->getId()
            );

            return new Response(
                $pdfContent,
                Response::HTTP_OK,
                [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => sprintf('attachment; filename="%s"', $filename),
                ]
            );

        } catch (\Exception $e) {
            $this->logger->error('Error downloading signed document', [
                'request_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return $this->json([
                'success' => false,
                'message' => 'Erreur lors du téléchargement du document: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

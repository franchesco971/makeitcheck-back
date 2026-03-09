<?php

namespace App\Service;

use App\Entity\Request;
use App\Enum\RequestStatus;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

/**
 * Service pour gérer le cycle de vie des signatures de contrats
 */
class SignatureWorkflowService
{
    public function __construct(
        private readonly YousignService $yousignService,
        private readonly ContractPdfGeneratorService $pdfGenerator,
        private readonly EntityManagerInterface $entityManager,
        private readonly LoggerInterface $logger,
        private readonly string $projectDir
    ) {
    }

    /**
     * Initie le processus de signature pour une Request
     */
    public function initiateSignature(Request $request): array
    {
        // Vérifications
        if ($request->getRequestStatus() !== RequestStatus::ACCEPTED) {
            throw new \InvalidArgumentException('La demande doit être acceptée avant d\'initier la signature');
        }

        if ($request->getYousignSignatureRequestId()) {
            throw new \InvalidArgumentException('Une demande de signature existe déjà pour ce contrat');
        }

        $contract = $request->getContract();
        $project = $contract->getProject();
        $applicant = $project->getApplicant();
        $provider = $request->getProvider();

        // 1. Générer le PDF
        $this->logger->info('Generating PDF for signature', ['request_id' => $request->getId()]);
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
                'signatureY' => 210,
            ],
            [
                'firstName' => $provider->getFirstName(),
                'lastName' => $provider->getLastName(),
                'email' => $provider->getEmail(),
                'signaturePage' => $signaturePage,
                'signatureX' => 345,
                'signatureY' => 210,
            ],
        ];

        // 3. Créer la signature request
        $documentName = sprintf(
            'Contrat_%s_%s_REQUEST_%d.pdf',
            $applicant->getLastName(),
            $provider->getLastName(),
            $request->getId()
        );

        $this->logger->info('signature workflow service : Creating Yousign signature request', [
            'request_id' => $request->getId(),
            'document_name' => $documentName,
        ]);

        $yousignResponse = $this->yousignService->createSignatureRequest(
            $documentName,
            $pdfBase64,
            $signers,
            null // Webhook URL à configurer selon l'environnement
        );

        // 4. Mettre à jour la Request
        $request->setYousignSignatureRequestId($yousignResponse['signatureRequestId']);
        $request->setYousignDocumentId($yousignResponse['documentId']);
        $request->setYousignStatus('ongoing');
        $request->setRequestStatus(RequestStatus::PENDING_SIGNATURE);

        $this->entityManager->flush();

        $this->logger->info('Signature request created successfully', [
            'request_id' => $request->getId(),
            'yousign_signature_request_id' => $yousignResponse['signatureRequestId'],
        ]);

        return $yousignResponse;
    }

    /**
     * Met à jour le statut d'une Request en fonction du statut Yousign
     */
    public function updateSignatureStatus(Request $request): void
    {
        $yousignSignatureRequestId = $request->getYousignSignatureRequestId();

        if (!$yousignSignatureRequestId) {
            return;
        }

        try {
            $yousignStatus = $this->yousignService->getSignatureRequestStatus($yousignSignatureRequestId);

            $status = $yousignStatus['status'] ?? null;
            $request->setYousignStatus($status);

            // Si toutes les signatures sont complètes
            if ($status === 'done') {
                $request->setRequestStatus(RequestStatus::SIGNED);
                $request->setSignedAt(new \DateTime());

                // On pourrait aussi télécharger et stocker le document signé ici
                $this->logger->info('Contract fully signed', [
                    'request_id' => $request->getId(),
                ]);
            }

            $this->entityManager->flush();

        } catch (\Exception $e) {
            $this->logger->error('Error updating signature status', [
                'request_id' => $request->getId(),
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Télécharge et stocke le document signé
     */
    public function downloadAndStoreSignedDocument(Request $request): ?string
    {
        $yousignSignatureRequestId = $request->getYousignSignatureRequestId();

        if (!$yousignSignatureRequestId) {
            return null;
        }

        try {
            $pdfContent = $this->yousignService->downloadSignedDocument($yousignSignatureRequestId);

            // Sauvegarder le fichier
            $uploadDir = $this->projectDir . '/public/uploads/signed-contracts';
            
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $filename = sprintf('contract_signed_%d_%s.pdf', $request->getId(), time());
            $filepath = $uploadDir . '/' . $filename;

            file_put_contents($filepath, $pdfContent);

            // Mettre à jour l'URL du document signé
            $documentUrl = '/uploads/signed-contracts/' . $filename;
            $request->setSignedDocumentUrl($documentUrl);

            $this->entityManager->flush();

            $this->logger->info('Signed document downloaded and stored', [
                'request_id' => $request->getId(),
                'file_path' => $filepath,
            ]);

            return $documentUrl;

        } catch (\Exception $e) {
            $this->logger->error('Error downloading signed document', [
                'request_id' => $request->getId(),
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }
}

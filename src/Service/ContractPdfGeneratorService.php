<?php

namespace App\Service;

use App\Entity\Contract;
use App\Entity\Request;
use App\Entity\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Psr\Log\LoggerInterface;

class ContractPdfGeneratorService
{
    private const CONTRACT_TYPE_BtoB = 'BtoB'; // Business to Business
    private const CONTRACT_TYPE_BtoC = 'BtoC'; // Business to Consumer
    private const CONTRACT_TYPE_CtoB = 'CtoB'; // Consumer to Business
    private const CONTRACT_TYPE_CtoC = 'CtoC'; // Consumer to Consumer

    public function __construct(
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Génère un PDF de contrat à partir d'une Request
     *
     * @return array{content: string, signaturePage: int}
     */
    public function generateContractPdf(Request $request): array
    {
        try {
            $contract = $request->getContract();
            $provider = $request->getProvider();
            $project = $contract->getProject();
            $applicant = $project->getApplicant();

            // Déterminer le type de contrat
            $contractType = $this->determineContractType($applicant, $provider);

            $this->logger->info('Generating contract PDF', [
                'contract_type' => $contractType,
                'request_id' => $request->getId(),
            ]);

            // Générer le HTML selon le type de contrat
            $html = $this->generateHtmlForContractType($contractType, $request, $contract, $applicant, $provider);

            // Convertir en PDF
            $result = $this->convertHtmlToPdf($html);

            return [
                'content' => base64_encode($result['content']),
                'signaturePage' => $result['pageCount'],
            ];

        } catch (\Exception $e) {
            $this->logger->error('Error generating contract PDF', [
                'error' => $e->getMessage(),
                'request_id' => $request->getId(),
            ]);

            throw new \RuntimeException('Erreur lors de la génération du PDF: ' . $e->getMessage());
        }
    }

    /**
     * Détermine le type de contrat selon le statut isProfessional des utilisateurs
     */
    private function determineContractType(User $applicant, User $provider): string
    {
        $applicantIsPro = $applicant->getIsProfessional();
        $providerIsPro = $provider->getIsProfessional();

        if ($applicantIsPro && $providerIsPro) {
            return self::CONTRACT_TYPE_BtoB;
        }

        if ($applicantIsPro && !$providerIsPro) {
            return self::CONTRACT_TYPE_BtoC;
        }

        if (!$applicantIsPro && $providerIsPro) {
            return self::CONTRACT_TYPE_CtoB;
        }

        return self::CONTRACT_TYPE_CtoC;
    }

    /**
     * Génère le HTML selon le type de contrat
     */
    private function generateHtmlForContractType(
        string $contractType,
        Request $request,
        Contract $contract,
        User $applicant,
        User $provider
    ): string {
        return match ($contractType) {
            self::CONTRACT_TYPE_BtoB => $this->generateBtoBContract($request, $contract, $applicant, $provider),
            self::CONTRACT_TYPE_BtoC => $this->generateBtoCContract($request, $contract, $applicant, $provider),
            self::CONTRACT_TYPE_CtoB => $this->generateCtoBContract($request, $contract, $applicant, $provider),
            self::CONTRACT_TYPE_CtoC => $this->generateCtoCContract($request, $contract, $applicant, $provider),
            default => throw new \RuntimeException('Type de contrat inconnu: ' . $contractType),
        };
    }

    /**
     * Modèle BtoB (Business to Business)
     */
    private function generateBtoBContract(Request $request, Contract $contract, User $applicant, User $provider): string
    {
        $project = $contract->getProject();
        $benefit = $contract->getBenefit();

        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contrat de Prestation de Services - BtoB</title>
    <style>
        {$this->getCommonStyles()}
        .contract-type { background: #0066cc; }
    </style>
</head>
<body>
    <div class="contract-type">CONTRAT DE PRESTATION DE SERVICES (B2B)</div>
    
    <h1>Contrat de Prestation de Services entre Professionnels</h1>
    
    <div class="section">
        <h2>ENTRE LES SOUSSIGNÉS :</h2>
        
        <div class="party">
            <h3>LE CLIENT (Donneur d'ordre)</h3>
            <p><strong>{$applicant->getFirstName()} {$applicant->getLastName()}</strong></p>
            <p>Email : {$applicant->getEmail()}</p>
            <p>Téléphone : {$applicant->getPhoneNumber()}</p>
            <p><em>Ci-après dénommé "le Client"</em></p>
        </div>
        
        <div class="party">
            <h3>LE PRESTATAIRE</h3>
            <p><strong>{$provider->getFirstName()} {$provider->getLastName()}</strong></p>
            <p>Email : {$provider->getEmail()}</p>
            <p>Téléphone : {$provider->getPhoneNumber()}</p>
            <p><em>Ci-après dénommé "le Prestataire"</em></p>
        </div>
    </div>
    
    <div class="section">
        <h2>ARTICLE 1 - OBJET DU CONTRAT</h2>
        <p>Le présent contrat a pour objet la prestation de services suivante :</p>
        <p><strong>Prestation :</strong> {$benefit?->getLabel()}</p>
        <p><strong>Projet :</strong> {$project->getTitle()}</p>
        <p><strong>Description :</strong> {$project->getDescription()}</p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 2 - DURÉE DE LA MISSION</h2>
        <p><strong>Date de début :</strong> {$this->formatDate($project->getStartDate())}</p>
        <p><strong>Date de fin :</strong> {$this->formatDate($project->getEndDate())}</p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 3 - CONDITIONS FINANCIÈRES</h2>
        {$this->generateRateSection($provider)}
    </div>
    
    <div class="section">
        <h2>ARTICLE 4 - OBLIGATIONS DU PRESTATAIRE</h2>
        <p>Le Prestataire s'engage à :</p>
        <ul>
            <li>Réaliser la mission avec diligence et professionnalisme</li>
            <li>Respecter les délais convenus</li>
            <li>Informer le Client de l'avancement de la mission</li>
            <li>Garantir la confidentialité des informations communiquées</li>
        </ul>
    </div>
    
    <div class="section">
        <h2>ARTICLE 5 - OBLIGATIONS DU CLIENT</h2>
        <p>Le Client s'engage à :</p>
        <ul>
            <li>Fournir les informations nécessaires à la réalisation de la mission</li>
            <li>Régler les honoraires dans les délais convenus</li>
            <li>Valider les livrables dans un délai raisonnable</li>
        </ul>
    </div>
    
    <div class="section">
        <h2>ARTICLE 6 - PROPRIÉTÉ INTELLECTUELLE</h2>
        <p>Les droits de propriété intellectuelle sur les travaux réalisés dans le cadre de cette mission seront transférés au Client après règlement intégral des honoraires.</p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 7 - CONFIDENTIALITÉ</h2>
        <p>Les parties s'engagent à conserver confidentielles toutes les informations échangées dans le cadre de ce contrat.</p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 8 - RÉSILIATION</h2>
        <p>Le présent contrat pourra être résilié par l'une ou l'autre des parties moyennant un préavis de 15 jours.</p>
    </div>
    
    <div class="signatures">
        <div class="signature-block">
            <h3>Le Client</h3>
            <p>{$applicant->getFirstName()} {$applicant->getLastName()}</p>
            <div class="signature-space">Signature électronique</div>
            <p>Date : {$this->formatDate(new \DateTime())}</p>
        </div>
        
        <div class="signature-block">
            <h3>Le Prestataire</h3>
            <p>{$provider->getFirstName()} {$provider->getLastName()}</p>
            <div class="signature-space">Signature électronique</div>
            <p>Date : {$this->formatDate(new \DateTime())}</p>
        </div>
    </div>
    
    <div class="footer">
        <p>Contrat généré le {$this->formatDate(new \DateTime())}</p>
        <p>Référence : REQUEST-{$request->getId()}</p>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Modèle BtoC (Business to Consumer)
     */
    private function generateBtoCContract(Request $request, Contract $contract, User $applicant, User $provider): string
    {
        $project = $contract->getProject();
        $benefit = $contract->getBenefit();

        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contrat de Prestation de Services - BtoC</title>
    <style>
        {$this->getCommonStyles()}
        .contract-type { background: #28a745; }
    </style>
</head>
<body>
    <div class="contract-type">CONTRAT DE PRESTATION DE SERVICES (B2C)</div>
    
    <h1>Contrat de Prestation de Services (Professionnel vers Particulier)</h1>
    
    <p><strong>Conformément aux dispositions du Code de la consommation</strong></p>
    
    <div class="section">
        <h2>ENTRE LES SOUSSIGNÉS :</h2>
        
        <div class="party">
            <h3>LE PROFESSIONNEL (Donneur d'ordre)</h3>
            <p><strong>{$applicant->getFirstName()} {$applicant->getLastName()}</strong></p>
            <p>Email : {$applicant->getEmail()}</p>
            <p>Téléphone : {$applicant->getPhoneNumber()}</p>
            <p><em>Ci-après dénommé "le Professionnel"</em></p>
        </div>
        
        <div class="party">
            <h3>LE PARTICULIER (Prestataire)</h3>
            <p><strong>{$provider->getFirstName()} {$provider->getLastName()}</strong></p>
            <p>Email : {$provider->getEmail()}</p>
            <p>Téléphone : {$provider->getPhoneNumber()}</p>
            <p><em>Ci-après dénommé "le Particulier"</em></p>
        </div>
    </div>
    
    <div class="section">
        <h2>ARTICLE 1 - OBJET DU CONTRAT</h2>
        <p>Le présent contrat a pour objet la prestation de services suivante :</p>
        <p><strong>Prestation :</strong> {$benefit?->getLabel()}</p>
        <p><strong>Projet :</strong> {$project->getTitle()}</p>
        <p><strong>Description :</strong> {$project->getDescription()}</p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 2 - DURÉE</h2>
        <p><strong>Date de début :</strong> {$this->formatDate($project->getStartDate())}</p>
        <p><strong>Date de fin :</strong> {$this->formatDate($project->getEndDate())}</p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 3 - RÉMUNÉRATION</h2>
        {$this->generateRateSection($provider)}
    </div>
    
    <div class="section">
        <h2>ARTICLE 4 - DROIT DE RÉTRACTATION</h2>
        <p class="highlight">Conformément à l'article L221-18 du Code de la consommation, le Particulier dispose d'un délai de 14 jours pour exercer son droit de rétractation sans avoir à justifier de motifs ni à payer de pénalités.</p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 5 - OBLIGATIONS DU PARTICULIER</h2>
        <ul>
            <li>Réaliser la prestation avec soin</li>
            <li>Respecter les délais convenus</li>
            <li>Informer le Professionnel de l'avancement</li>
        </ul>
    </div>
    
    <div class="signatures">
        <div class="signature-block">
            <h3>Le Professionnel</h3>
            <p>{$applicant->getFirstName()} {$applicant->getLastName()}</p>
            <div class="signature-space">Signature électronique</div>
            <p>Date : {$this->formatDate(new \DateTime())}</p>
        </div>
        
        <div class="signature-block">
            <h3>Le Particulier</h3>
            <p>{$provider->getFirstName()} {$provider->getLastName()}</p>
            <div class="signature-space">Signature électronique</div>
            <p>Date : {$this->formatDate(new \DateTime())}</p>
        </div>
    </div>
    
    <div class="footer">
        <p>Contrat généré le {$this->formatDate(new \DateTime())}</p>
        <p>Référence : REQUEST-{$request->getId()}</p>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Modèle CtoB (Consumer to Business)
     */
    private function generateCtoBContract(Request $request, Contract $contract, User $applicant, User $provider): string
    {
        $project = $contract->getProject();
        $benefit = $contract->getBenefit();

        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contrat de Prestation de Services - CtoB</title>
    <style>
        {$this->getCommonStyles()}
        .contract-type { background: #fd7e14; }
    </style>
</head>
<body>
    <div class="contract-type">CONTRAT DE PRESTATION DE SERVICES (C2B)</div>
    
    <h1>Contrat de Prestation de Services (Particulier vers Professionnel)</h1>
    
    <div class="section">
        <h2>ENTRE LES SOUSSIGNÉS :</h2>
        
        <div class="party">
            <h3>LE PARTICULIER (Donneur d'ordre)</h3>
            <p><strong>{$applicant->getFirstName()} {$applicant->getLastName()}</strong></p>
            <p>Email : {$applicant->getEmail()}</p>
            <p>Téléphone : {$applicant->getPhoneNumber()}</p>
            <p><em>Ci-après dénommé "le Particulier"</em></p>
        </div>
        
        <div class="party">
            <h3>LE PROFESSIONNEL (Prestataire)</h3>
            <p><strong>{$provider->getFirstName()} {$provider->getLastName()}</strong></p>
            <p>Email : {$provider->getEmail()}</p>
            <p>Téléphone : {$provider->getPhoneNumber()}</p>
            <p><em>Ci-après dénommé "le Professionnel"</em></p>
        </div>
    </div>
    
    <div class="section">
        <h2>ARTICLE 1 - OBJET DU CONTRAT</h2>
        <p>Le présent contrat a pour objet la prestation de services suivante :</p>
        <p><strong>Prestation :</strong> {$benefit?->getLabel()}</p>
        <p><strong>Projet :</strong> {$project->getTitle()}</p>
        <p><strong>Description :</strong> {$project->getDescription()}</p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 2 - DURÉE</h2>
        <p><strong>Date de début :</strong> {$this->formatDate($project->getStartDate())}</p>
        <p><strong>Date de fin :</strong> {$this->formatDate($project->getEndDate())}</p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 3 - CONDITIONS TARIFAIRES</h2>
        {$this->generateRateSection($provider)}
        <p class="highlight">Les tarifs s'entendent TTC (TVA applicable le cas échéant).</p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 4 - OBLIGATIONS DU PROFESSIONNEL</h2>
        <ul>
            <li>Réaliser la prestation conformément aux règles de l'art</li>
            <li>Respecter les normes professionnelles en vigueur</li>
            <li>Souscrire une assurance responsabilité civile professionnelle</li>
            <li>Fournir un devis détaillé avant toute intervention</li>
        </ul>
    </div>
    
    <div class="section">
        <h2>ARTICLE 5 - GARANTIES</h2>
        <p>Le Professionnel garantit la conformité de ses prestations et s'engage à corriger tout défaut ou malfaçon dans un délai raisonnable.</p>
    </div>
    
    <div class="signatures">
        <div class="signature-block">
            <h3>Le Particulier</h3>
            <p>{$applicant->getFirstName()} {$applicant->getLastName()}</p>
            <div class="signature-space">Signature électronique</div>
            <p>Date : {$this->formatDate(new \DateTime())}</p>
        </div>
        
        <div class="signature-block">
            <h3>Le Professionnel</h3>
            <p>{$provider->getFirstName()} {$provider->getLastName()}</p>
            <div class="signature-space">Signature électronique</div>
            <p>Date : {$this->formatDate(new \DateTime())}</p>
        </div>
    </div>
    
    <div class="footer">
        <p>Contrat généré le {$this->formatDate(new \DateTime())}</p>
        <p>Référence : REQUEST-{$request->getId()}</p>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Modèle CtoC (Consumer to Consumer)
     */
    private function generateCtoCContract(Request $request, Contract $contract, User $applicant, User $provider): string
    {
        $project = $contract->getProject();
        $benefit = $contract->getBenefit();

        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contrat de Prestation de Services - CtoC</title>
    <style>
        {$this->getCommonStyles()}
        .contract-type { background: #6c757d; }
    </style>
</head>
<body>
    <div class="contract-type">CONTRAT DE PRESTATION DE SERVICES (C2C)</div>
    
    <h1>Contrat de Prestation de Services entre Particuliers</h1>
    
    <div class="section">
        <h2>ENTRE LES SOUSSIGNÉS :</h2>
        
        <div class="party">
            <h3>LE DEMANDEUR</h3>
            <p><strong>{$applicant->getFirstName()} {$applicant->getLastName()}</strong></p>
            <p>Email : {$applicant->getEmail()}</p>
            <p>Téléphone : {$applicant->getPhoneNumber()}</p>
            <p><em>Ci-après dénommé "le Demandeur"</em></p>
        </div>
        
        <div class="party">
            <h3>LE PRESTATAIRE</h3>
            <p><strong>{$provider->getFirstName()} {$provider->getLastName()}</strong></p>
            <p>Email : {$provider->getEmail()}</p>
            <p>Téléphone : {$provider->getPhoneNumber()}</p>
            <p><em>Ci-après dénommé "le Prestataire"</em></p>
        </div>
    </div>
    
    <div class="section">
        <h2>ARTICLE 1 - OBJET</h2>
        <p>Le présent accord a pour objet :</p>
        <p><strong>Prestation :</strong> {$benefit?->getLabel()}</p>
        <p><strong>Projet :</strong> {$project->getTitle()}</p>
        <p><strong>Description :</strong> {$project->getDescription()}</p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 2 - PÉRIODE D'INTERVENTION</h2>
        <p><strong>Date de début :</strong> {$this->formatDate($project->getStartDate())}</p>
        <p><strong>Date de fin :</strong> {$this->formatDate($project->getEndDate())}</p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 3 - CONTREPARTIE FINANCIÈRE</h2>
        {$this->generateRateSection($provider)}
        <p><em>Montants convenus entre particuliers, sans TVA.</em></p>
    </div>
    
    <div class="section">
        <h2>ARTICLE 4 - ENGAGEMENTS DU PRESTATAIRE</h2>
        <ul>
            <li>Réaliser la prestation selon ses compétences</li>
            <li>Respecter les délais convenus</li>
            <li>Informer le Demandeur en cas de difficulté</li>
        </ul>
    </div>
    
    <div class="section">
        <h2>ARTICLE 5 - ENGAGEMENTS DU DEMANDEUR</h2>
        <ul>
            <li>Fournir les informations nécessaires</li>
            <li>Régler les montants convenus</li>
            <li>Faciliter la réalisation de la prestation</li>
        </ul>
    </div>
    
    <div class="section">
        <h2>ARTICLE 6 - RÉSOLUTION AMIABLE</h2>
        <p>En cas de litige, les parties s'engagent à rechercher une solution amiable avant toute action en justice.</p>
    </div>
    
    <div class="signatures">
        <div class="signature-block">
            <h3>Le Demandeur</h3>
            <p>{$applicant->getFirstName()} {$applicant->getLastName()}</p>
            <div class="signature-space">Signature électronique</div>
            <p>Date : {$this->formatDate(new \DateTime())}</p>
        </div>
        
        <div class="signature-block">
            <h3>Le Prestataire</h3>
            <p>{$provider->getFirstName()} {$provider->getLastName()}</p>
            <div class="signature-space">Signature électronique</div>
            <p>Date : {$this->formatDate(new \DateTime())}</p>
        </div>
    </div>
    
    <div class="footer">
        <p>Contrat généré le {$this->formatDate(new \DateTime())}</p>
        <p>Référence : REQUEST-{$request->getId()}</p>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Génère la section tarifs
     */
    private function generateRateSection(User $provider): string
    {
        $rates = $provider->getRates();
        
        if ($rates->isEmpty()) {
            return '<p><em>Tarifs à définir</em></p>';
        }

        // Prendre le premier tarif (ou le tarif actif si vous avez cette logique)
        $rate = $rates->first();

        $hourRate = $rate->getHourRate();
        $dayRate = $rate->getDayRate();

        $ratesHtml = '<ul>';
        
        if ($hourRate > 0) {
            $ratesHtml .= "<li><strong>Tarif horaire :</strong> " . number_format($hourRate, 2, ',', ' ') . " €/heure</li>";
        }
        
        if ($dayRate > 0) {
            $ratesHtml .= "<li><strong>Tarif journalier :</strong> " . number_format($dayRate, 2, ',', ' ') . " €/jour</li>";
        }
        
        $ratesHtml .= '</ul>';

        return $ratesHtml;
    }

    /**
     * Styles CSS communs à tous les modèles
     */
    private function getCommonStyles(): string
    {
        return <<<CSS
body {
    font-family: Arial, sans-serif;
    line-height: 1.6;
    color: #333;
    max-width: 210mm;
    margin: 0 auto;
    padding: 20px;
}

.contract-type {
    color: white;
    padding: 10px;
    text-align: center;
    font-weight: bold;
    font-size: 16px;
    margin-bottom: 20px;
}

h1 {
    color: #2c3e50;
    text-align: center;
    border-bottom: 3px solid #3498db;
    padding-bottom: 10px;
    margin-bottom: 30px;
}

h2 {
    color: #34495e;
    background: #ecf0f1;
    padding: 10px;
    margin-top: 30px;
    border-left: 4px solid #3498db;
}

h3 {
    color: #2980b9;
    margin-bottom: 10px;
}

.section {
    margin-bottom: 30px;
}

.party {
    background: #f8f9fa;
    padding: 15px;
    margin: 15px 0;
    border-left: 4px solid #3498db;
}

.party p {
    margin: 5px 0;
}

.highlight {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 10px;
    margin: 10px 0;
}

ul {
    margin: 10px 0;
    padding-left: 30px;
}

li {
    margin: 8px 0;
}

.signatures {
    display: table;
    width: 100%;
    margin-top: 50px;
    page-break-before: always;
    page-break-inside: avoid;
}

.signature-block {
    display: table-cell;
    width: 45%;
    text-align: center;
    padding: 20px;
    vertical-align: top;
}

.signature-space {
    border-top: 2px solid #000;
    margin-top: 80px;
    padding-top: 10px;
    font-style: italic;
    color: #666;
}

.footer {
    margin-top: 50px;
    padding-top: 20px;
    border-top: 2px solid #ddd;
    text-align: center;
    font-size: 12px;
    color: #666;
}

@media print {
    body {
        padding: 0;
    }
    .page-break {
        page-break-before: always;
    }
}
CSS;
    }

    /**
     * Convertit le HTML en PDF
     *
     * @return array{content: string, pageCount: int}
     */
    private function convertHtmlToPdf(string $html): array
    {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return [
            'content' => $dompdf->output(),
            'pageCount' => $dompdf->getCanvas()->get_page_count(),
        ];
    }

    /**
     * Formate une date
     */
    private function formatDate(?\DateTimeInterface $date): string
    {
        if (!$date) {
            return 'Non définie';
        }

        return $date->format('d/m/Y');
    }
}

# Configuration du Webhook Yousign

## URL du Webhook

Pour recevoir les notifications de Yousign, configurez l'URL suivante dans votre compte Yousign :

```
https://votre-domaine.com/api/webhooks/yousign
```

## Configuration en développement

En développement local, vous devez exposer votre serveur local avec un outil comme **ngrok** :

```bash
# Installer ngrok
brew install ngrok  # macOS
# ou
snap install ngrok  # Linux

# Exposer le port local
ngrok http 12800

# Utiliser l'URL générée comme webhook
# Exemple: https://abc123.ngrok.io/api/webhooks/yousign
```

## Sécurité

Le webhook vérifie la signature HMAC SHA256 de Yousign pour garantir l'authenticité des requêtes.

Configurez le secret dans `.env.local` :

```env
YOUSIGN_WEBHOOK_SECRET=votre_secret_webhook_yousign
```

## Événements gérés

Le webhook traite les événements suivants :

### 1. `signature_request.started`
- Déclenché quand la demande de signature est créée et envoyée
- Action : Met à jour le statut à `ongoing`

### 2. `signer.signed`
- Déclenché quand un signataire signe le document
- Action : Log l'événement (informatif)

### 3. `signature_request.signed`
- Déclenché quand toutes les signatures sont collectées
- Action : Log l'événement (informatif)

### 4. `signature_request.done`
- Déclenché quand le document est finalisé et prêt
- Actions :
  - Met à jour le statut de la Request à `SIGNED`
  - Télécharge le document signé
  - Stocke le PDF dans `/public/uploads/signed-contracts/`
  - Met à jour `signedDocumentUrl` et `signedAt`

### 5. `signature_request.declined`
- Déclenché si un signataire refuse de signer
- Action : Met à jour le statut à `declined`

### 6. `signature_request.expired`
- Déclenché si la demande expire (délai dépassé)
- Action : Met à jour le statut à `expired`

## Format de payload Yousign

Exemple de payload reçu pour `signature_request.done` :

```json
{
  "event_type": "signature_request.done",
  "signature_request": {
    "id": "/signature_requests/abc123-def456",
    "status": "done",
    "name": "Contrat_Doe_Smith_REQUEST_42.pdf",
    "created_at": "2026-03-05T10:00:00Z",
    "updated_at": "2026-03-05T14:30:00Z"
  }
}
```

## Test en développement

Un endpoint de test est disponible en mode développement :

```bash
POST /api/webhooks/yousign/test
Content-Type: application/json

{
  "request_id": 42,
  "event_type": "signature_request.done"
}
```

Cet endpoint simule un webhook Yousign pour tester le flux sans attendre de vraies signatures.

## Workflow complet

```
1. POST /api/requests/{id}/send-for-signature
   ↓
2. Backend génère PDF + crée signature Yousign
   ↓
3. Yousign envoie emails aux signataires
   ↓
4. Webhook: signature_request.started
   ↓
5. Signataire 1 signe → Webhook: signer.signed
   ↓
6. Signataire 2 signe → Webhook: signer.signed
   ↓
7. Toutes signatures collectées → Webhook: signature_request.signed
   ↓
8. Document finalisé → Webhook: signature_request.done
   ↓
9. Backend télécharge le PDF signé
   ↓
10. Statut Request passe à SIGNED
```

## Logs

Tous les événements webhook sont loggés dans les logs Symfony :

```bash
# Voir les logs en temps réel
docker exec makeitbook-back tail -f var/log/dev.log | grep webhook
```

## Dépannage

### Le webhook n'est pas appelé
- Vérifiez que l'URL est correctement configurée dans Yousign
- En dev, vérifiez que ngrok est actif
- Vérifiez les logs de Yousign dans leur dashboard

### Signature invalide
- Vérifiez que `YOUSIGN_WEBHOOK_SECRET` correspond au secret configuré dans Yousign
- En dev, vous pouvez temporairement désactiver la vérification

### Document non téléchargé
- Vérifiez les permissions du dossier `/public/uploads/signed-contracts/`
- Vérifiez les logs pour voir les erreurs détaillées

```bash
chmod -R 777 /public/uploads/signed-contracts/
```

# 🔌 Guide d'Intégration API E-commerce - TawssilGo

Ce guide est destiné aux développeurs et administrateurs de plateformes e-commerce externes (Shopify, WooCommerce, prestashop, ou développements sur mesure) souhaitant automatiser la création et le suivi de leurs demandes de livraison directement dans le système **TawssilGo**.

> [!NOTE]
> Les endpoints présentés dans cette documentation sont **publics** et ne nécessitent pas de jeton d'authentification Bearer. L'identification et l'autorisation se font de manière transparente via l'identifiant unique du marchand : le `client_id`.

---

## 🚀 Informations Générales

*   **URL de base de l'API :** `https://api.tawssilgo.com/api` *(à adapter selon l'environnement de production)*
*   **Format d'échange :** JSON (`Content-Type: application/json`)
*   **Encodage :** UTF-8

---

## 🛠️ 1. APIs Auxiliaires : Wilayas et Communes

Pour assurer une cohérence parfaite des adresses de livraison et éviter les erreurs de saisie manuelle, il est fortement recommandé d'utiliser nos listes officielles de wilayas et de communes pour alimenter vos formulaires de commande.

### 1.1 Récupérer la liste des Wilayas
Obtient la liste de toutes les wilayas (provinces) avec leurs codes correspondants.

*   **Méthode :** `GET`
*   **Endpoint :** `/wilayas`

#### Réponse de succès (200 OK)
```json
{
  "success": true,
  "data": [
    {
      "code": "01",
      "name": "Adrar"
    },
    {
      "code": "16",
      "name": "Alger"
    },
    {
      "code": "31",
      "name": "Oran"
    }
    // ... reste des wilayas
  ]
}
```

### 1.2 Récupérer les Communes d'une Wilaya
Obtient la liste des communes (municipalités) associées à une wilaya spécifique en utilisant son code.

*   **Méthode :** `GET`
*   **Endpoint :** `/wilayas/{wilayaCode}/communes`
*   **Exemple :** `/wilayas/16/communes` (Pour Alger)

#### Réponse de succès (200 OK)
```json
{
  "success": true,
  "data": [
    "Alger Centre",
    "Sidi M'hamed",
    "El Biar",
    "Bab El Oued"
    // ... reste des communes
  ]
}
```

---

## 📦 2. Création Directe d'une Demande de Livraison

Ce point de terminaison permet à un site e-commerce de créer directement une demande de livraison dès la validation d'une commande.

*   **Méthode :** `POST`
*   **Endpoint :** `/ecommerce/demandes-livraison`

### 📋 Paramètres du Body (JSON)

| Champ | Type | Obligatoire | Description |
| :--- | :--- | :--- | :--- |
| `client_id` | String (UUID) | **Oui** | Votre identifiant unique de client/marchand dans le système TawssilGo. |
| `destinataire_nom` | String | **Oui** | Nom complet du client final (acheteur). |
| `destinataire_telephone`| String | **Oui** | Numéro de téléphone du destinataire. |
| `destinataire_email` | String | Non | Adresse e-mail du destinataire (facultatif). |
| `wilaya` | String | **Oui** | Wilaya de livraison (doit correspondre à la liste officielle). |
| `commune` | String | **Oui** | Commune de livraison (doit correspondre à la liste officielle). |
| `addresse_delivery` | String | Non | Adresse de livraison détaillée (rue, bâtiment, etc.). |
| `colis_prix` | Numeric | **Oui** | Prix du colis à collecter à la livraison (**COD - Cash on Delivery**). Mettre `0` si déjà payé en ligne. |
| `colis_poids` | Numeric | Non | Poids estimé en kg (défaut : `1.0`). |
| `colis_type` | String | Non | Type de marchandise (ex: `Vêtements`, `Électronique`, défaut : `Produit`). |
| `code_colis` | String | Non | Votre référence de commande interne (ex: `#10943`). Recommandé pour le suivi synchrone. |
| `depose_au_depot` | Boolean | Non | `true` si vous déposez vous-même le colis à notre agence, `false` si nous devons venir le chercher chez vous (défaut : `false`). |
| `livraison_gratuite` | Boolean | Non | `true` si les frais de livraison sont offerts au client final (défaut : `false`). |
| `type_livraison` | String | Non | Type d'action : `Livraison`, `Échange` ou `Pick-up` (défaut : `Livraison`). |
| `prestation` | String | Non | Mode de remise : `A domicile` ou `Stop Desk` (défaut : `A domicile`). |
| `prix` | Numeric | Non | Frais de livraison convenus. |
| `lat_delivery` | Numeric | Non | Latitude géographique de l'adresse de livraison. |
| `lng_delivery` | Numeric | Non | Longitude géographique de l'adresse de livraison. |
| `info_additionnel` | String | Non | Notes complémentaires, instructions spéciales pour le livreur. |

#### 💡 Système Intelligent de Récupération du Point de Retrait (Pickup)
Si vous optez pour le ramassage à votre adresse (`depose_au_depot: false`) et que vous ne fournissez **pas** d'adresse de dépôt (`wilaya_depot`, `commune_depot`, `addresse_depot`), le système TawssilGo **recherche automatiquement votre dernière demande de livraison** pour copier vos coordonnées de ramassage. Cela vous évite de renvoyer vos coordonnées géographiques et postales à chaque requête.

Si nécessaire, vous pouvez forcer une adresse de dépôt différente avec les champs optionnels suivants :
*   `wilaya_depot` (String)
*   `commune_depot` (String)
*   `addresse_depot` (String)
*   `lat_depot` (Numeric)
*   `lng_depot` (Numeric)

---

### 📥 Exemple de Requête JSON
```json
{
  "client_id": "9c8936ac-bae5-43a5-90dd-1d3b55438d89",
  "destinataire_nom": "Kamel Bouzidi",
  "destinataire_telephone": "0550123456",
  "destinataire_email": "kamel.b@gmail.com",
  "wilaya": "Oran",
  "commune": "Oran",
  "addresse_delivery": "32 Rue Larbi Ben M'hidi",
  "colis_prix": 6500.00,
  "colis_poids": 1.5,
  "colis_type": "Chaussures",
  "code_colis": "CMD-2026-9923",
  "depose_au_depot": false,
  "livraison_gratuite": false,
  "prestation": "A domicile",
  "info_additionnel": "Appeler avant de livrer s'il vous plaît."
}
```

### 📤 Exemple de Réponse (201 Created)
```json
{
  "success": true,
  "message": "Demande de livraison enregistrée avec succès",
  "data": {
    "id": 48,
    "client_id": "9c8936ac-bae5-43a5-90dd-1d3b55438d89",
    "depose_au_depot": false,
    "livraison_gratuite": false,
    "wilaya_depot": "Alger",
    "commune_depot": "Bab Ezzouar",
    "addresse_depot": "Cité Boushaki F2",
    "lat_depot": 36.7261,
    "lng_depot": 3.1822,
    "wilaya": "Oran",
    "commune": "Oran",
    "addresse_delivery": "32 Rue Larbi Ben M'hidi",
    "info_additionnel": "Appeler avant de livrer s'il vous plaît.",
    "destinataire_id": 14,
    "colis_id": 82,
    "prix": 0,
    "type_livraison": "Livraison",
    "prestation": "A domicile",
    "lat_delivery": null,
    "lng_delivery": null,
    "created_at": "2026-05-29T16:20:00.000000Z",
    "updated_at": "2026-05-29T16:20:00.000000Z",
    "colis": {
      "id": 82,
      "poids": 1.5,
      "colis_type": "Chaussures",
      "colis_label": "COLIS-66574F9A2A5C1",
      "colis_photo": null,
      "colis_photo_url": null,
      "colis_prix": 6500,
      "code_colis": "CMD-2026-9923"
    },
    "livraison": {
      "id": "e6741b21-4f18-40e1-bb9b-73b36ab84ef0",
      "client_id": "9c8936ac-bae5-43a5-90dd-1d3b55438d89",
      "demande_livraisons_id": 48,
      "code_pin": "54823",
      "status": "en_attente",
      "payment_status": "pending"
    }
  }
}
```

> [!IMPORTANT]
> Notez bien le champ `colis.colis_label` (ex: `COLIS-66574F9A2A5C1`) retourné dans la réponse. C'est l'identifiant de suivi universel qui permettra d'utiliser l'interface de tracking publique.

---

## 🔍 3. Suivi et Statut des Livraisons

Vous disposez de deux manières d'interroger le statut des expéditions depuis votre site externe.

### 3.1 Suivi par Référence E-commerce (`code_colis`)
Permet de récupérer instantanément le statut d'un colis en utilisant votre propre référence interne (le `code_colis` envoyé lors de la création).

*   **Méthode :** `GET`
*   **Endpoint :** `/ecommerce/demandes-livraison/status`
*   **Query Parameters :**
    *   `client_id` (required) : Votre ID client marchand.
    *   `code_colis` (required) : Votre référence de commande interne.

#### Exemple de Requête
`GET /api/ecommerce/demandes-livraison/status?client_id=9c8936ac-bae5-43a5-90dd-1d3b55438d89&code_colis=CMD-2026-9923`

#### Exemple de Réponse (200 OK)
```json
{
  "success": true,
  "data": {
    "id": 48,
    "colis_label": "COLIS-66574F9A2A5C1",
    "code_colis": "CMD-2026-9923",
    "status": "en_attente",
    "payment_status": "pending",
    "created_at": "2026-05-29T16:20:00.000000Z",
    "updated_at": "2026-05-29T16:20:00.000000Z"
  }
}
```

---

### 3.2 Suivi Public par Label de Suivi (`colis_label`)
Cette API publique renvoie l'historique complet, les détails et le statut de la livraison associée au label unique de colis généré par notre système. Vous pouvez utiliser ce lien pour rediriger vos clients vers une page de suivi.

*   **Méthode :** `GET`
*   **Endpoint :** `/livraisons/track/{colis_label}`
*   **Exemple :** `/livraisons/track/COLIS-66574F9A2A5C1`

#### Exemple de Réponse (200 OK)
```json
{
  "id": "e6741b21-4f18-40e1-bb9b-73b36ab84ef0",
  "client_id": "9c8936ac-bae5-43a5-90dd-1d3b55438d89",
  "demande_livraisons_id": 48,
  "status": "en_transit",
  "code_pin": "54823",
  "date_ramassage": "2026-05-29",
  "date_livraison": null,
  "colis": {
    "id": 82,
    "poids": 1.5,
    "colis_label": "COLIS-66574F9A2A5C1",
    "colis_prix": 6500,
    "code_colis": "CMD-2026-9923"
  },
  "commentaires": [
    {
      "id": 105,
      "commentaire": "Colis ramassé au dépôt du marchand",
      "created_at": "2026-05-29T17:00:00.000000Z"
    }
  ]
}
```

---

## 📖 4. Glossaire des Statuts

### 4.1 Statuts de Livraison (`status`)
Représente l'état d'avancement physique du colis dans notre réseau.

| Statut | Signification | Description |
| :--- | :--- | :--- |
| `en_attente` | En attente de ramassage | La demande est enregistrée. Notre livreur doit venir récupérer le colis chez le marchand. |
| `prise_en_charge_ramassage` | Ramassage assigné | Un livreur ramasseur a été affecté pour aller collecter votre colis. |
| `ramasse` | Colis collecté | Le colis a été récupéré avec succès chez le marchand. |
| `en_transit` | En transit / Hub | Le colis a été déposé au dépôt principal (Hub) ou est en cours d'acheminement vers la wilaya cible. |
| `prise_en_charge_livraison` | En cours de livraison | Le colis est dans les mains du livreur final et est en cours de livraison au client ce jour-même. |
| `livre` | Livré avec succès | Le colis a été remis au destinataire final et le paiement a été perçu. |
| `annule` | Annulé / Retourné | La livraison a été annulée (refus du client, injoignable, etc.) et le colis vous sera retourné. |

### 4.2 Statuts Financiers (`payment_status`)
Utile pour suivre le reversement des fonds collectés en contre-remboursement (COD).

| Statut Financier | Signification | Description |
| :--- | :--- | :--- |
| `pending` | En attente | Le colis n'est pas encore livré ou les fonds n'ont pas encore été traités. |
| `available` | Disponible pour transfert | Le colis est livré, l'argent a été collecté et est prêt à vous être versé. |
| `in_transit` | Reversement en cours | Le virement ou transfert de vos gains est en cours d'exécution par nos services financiers. |
| `paid` | Payé | Les fonds collectés ont été intégralement reversés sur votre compte marchand. |

---

## 💻 5. Exemples de Code d'Intégration

### 5.1 Exemple en PHP (avec cURL)
```php
<?php

$url = "https://api.tawssilgo.com/api/ecommerce/demandes-livraison";
$data = [
    "client_id" => "9c8936ac-bae5-43a5-90dd-1d3b55438d89",
    "destinataire_nom" => "Kamel Bouzidi",
    "destinataire_telephone" => "0550123456",
    "wilaya" => "Oran",
    "commune" => "Oran",
    "addresse_delivery" => "32 Rue Larbi Ben M'hidi",
    "colis_prix" => 6500,
    "code_colis" => "CMD-2026-9923"
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 201) {
    $result = json_decode($response, true);
    echo "Succès ! ID Livraison : " . $result['data']['livraison']['id'] . "\n";
    echo "Label de suivi : " . $result['data']['colis']['colis_label'] . "\n";
} else {
    echo "Erreur (Code " . $httpCode . ") : " . $response . "\n";
}
```

### 5.2 Exemple en JavaScript (Node.js ou Browser Fetch)
```javascript
const url = 'https://api.tawssilgo.com/api/ecommerce/demandes-livraison';

const payload = {
  client_id: '9c8936ac-bae5-43a5-90dd-1d3b55438d89',
  destinataire_nom: 'Kamel Bouzidi',
  destinataire_telephone: '0550123456',
  wilaya: 'Oran',
  commune: 'Oran',
  addresse_delivery: '32 Rue Larbi Ben M'hidi',
  colis_prix: 6500,
  code_colis: 'CMD-2026-9923'
};

fetch(url, {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify(payload)
})
.then(response => {
  if (!response.ok) {
    throw new Error(`HTTP error! status: ${response.status}`);
  }
  return response.json();
})
.then(data => {
  console.log('Demande créée avec succès :', data.data.colis.colis_label);
})
.catch(error => {
  console.error('Erreur d\'intégration :', error);
});
```

---

## ⚠️ 6. Bonnes Pratiques & Gestion des Erreurs

1.  **Gestion de la validation (422 Unprocessable Entity) :** Si vos données d'adresse ne correspondent pas exactement aux wilayas/communes attendues, l'API renverra un code `422` avec le détail précis des champs en erreur. Veillez à intercepter ces erreurs pour en avertir vos clients ou votre système de logs.
2.  **Unicité du `code_colis` :** Il est recommandé d'envoyer votre identifiant de commande e-commerce comme `code_colis`. Cela évite la création de doublons accidentels en cas de re-soumission d'une requête échouée, et simplifie la réconciliation comptable.
3.  **Stockage du `colis_label` :** Stockez précieusement le `colis_label` renvoyé lors de la création pour pouvoir générer des étiquettes ou afficher directement le lien de suivi à vos acheteurs dans leur espace client.

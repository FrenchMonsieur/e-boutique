# e-boutique – Sick Sad World

Site de vente en ligne en **PHP natif** (sans framework) et **MySQL**, organisé en **MVC**, avec un accent sur la sécurité.
TP de BTS SIO option SLAM (mars-avril 2026).

**Site en ligne :** https://e-boutique-ssw.infinityfree.io

## Fonctionnalités

| Qui | Ce qu'il peut faire |
| --- | --- |
| Visiteur | Voir et trier les produits, créer un compte, se connecter |
| Client | Voir la fiche d'un produit, gérer son panier (ajout, retrait, total) |
| Vendeur | Ajouter un produit avec image, prix, catégorie et stock |

- Stock mis à jour à chaque ajout ou retrait du panier
- Prix TTC et HT (TVA 20 %)
- Mot de passe de 15 caractères minimum avec majuscule, minuscule, chiffre et caractère spécial

## Technologies

PHP natif · MySQL · PDO · sessions PHP · HTML / CSS · hébergement InfinityFree

## Organisation du code (MVC)

```
index.php          → point d'entrée, démarre la session
router.php         → choisit le contrôleur selon le paramètre "action"
controllers/       → authController, productController, cartController
models/            → requêtes SQL préparées (PDO)
view/              → pages HTML (produits, panier, connexion, inscription)
config/database.php→ connexion à MySQL + fonction d'échappement e()
eboutique.sql      → création des 6 tables
insert.sql         → données de test
```

## Base de données

`users`, `dealers`, `categories`, `products`, `cart` (un panier par client), `cart_items`, reliées par clés étrangères avec suppressions en cascade.

## Sécurité

- Requêtes préparées PDO contre l'injection SQL
- Mots de passe hachés avec bcrypt
- Affichage échappé avec `htmlspecialchars` contre le XSS
- Même message d'erreur si l'e-mail ou le mot de passe est faux
- Pages réservées selon le type de compte (client ou vendeur)
- Images limitées à png, jpg, jpeg et webp, 2 Mo maximum, nom unique

## Lancer le projet en local

Prérequis : un serveur local PHP / MySQL (WAMP, XAMPP ou MAMP).

1. Cloner le dépôt dans le dossier du serveur web :
   ```bash
   git clone https://github.com/FrenchMonsieur/e-boutique.git
   ```
2. Importer `eboutique.sql` puis `insert.sql` dans MySQL (par exemple avec phpMyAdmin).
3. Vérifier les identifiants de connexion dans `config/database.php`.
4. Ouvrir http://localhost/e-boutique/

## Pistes d'amélioration

- Jetons CSRF sur les formulaires et `session_regenerate_id` à la connexion
- Vérifier le contenu réel des images envoyées
- Retirer le code de débogage et les fichiers de test
- Transformer le panier en commande
- Permettre au vendeur de modifier ou supprimer ses produits

---

Auteur : Bou – [Portfolio](https://boundy-portfolio.netlify.app/) · [GitHub](https://github.com/FrenchMonsieur)

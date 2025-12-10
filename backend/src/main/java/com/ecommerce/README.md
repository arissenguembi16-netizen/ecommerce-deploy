# Projet E-commerce Spring Boot - Documentation Complète

## 📋 Table des matières
- [Description du projet](#description-du-projet)
- [Technologies utilisées](#technologies-utilisées)
- [Fonctionnalités](#fonctionnalités)
- [Architecture du projet](#architecture-du-projet)
- [Installation et configuration](#installation-et-configuration)
- [Utilisation avec Docker](#utilisation-avec-docker)
- [Endpoints API](#endpoints-api)
- [Tests avec Swagger](#tests-avec-swagger)
- [Sécurité](#sécurité)

## 📝 Description du projet

Application backend e-commerce complète avec :
- Authentification sécurisée JWT
- Système OTP par email
- Gestion des rôles (ADMIN et CLIENT)
- CRUD complet pour catégories et produits
- Upload d'images
- Documentation Swagger
- Dockerisation complète

## 🛠 Technologies utilisées

- **Java 17**
- **Spring Boot 3.2.0**
- **Spring Security** - Authentification et autorisation
- **JWT** - Tokens sécurisés
- **MySQL 8.0** - Base de données
- **Spring Data JPA** - ORM
- **Spring Mail** - Envoi d'emails
- **Swagger/OpenAPI** - Documentation API
- **Docker** - Conteneurisation
- **Maven** - Gestion des dépendances

## ✨ Fonctionnalités

### 1. Authentification et Gestion des utilisateurs
- ✅ Inscription avec validation email
- ✅ Système OTP (One-Time Password)
- ✅ Connexion avec JWT
- ✅ Gestion du profil utilisateur
- ✅ Rôles ADMIN et CLIENT

### 2. Gestion des Catégories
- ✅ CRUD complet (Admin)
- ✅ Consultation (Client & Admin)
- ✅ Validation des données

### 3. Gestion des Produits
- ✅ CRUD complet (Admin)
- ✅ Upload d'images
- ✅ Filtrage par catégorie
- ✅ Consultation (Client & Admin)

### 4. Sécurité
- ✅ Authentification JWT
- ✅ Autorisation basée sur les rôles
- ✅ Protection des endpoints
- ✅ Validation des données

## 🏗 Architecture du projet

```
src/main/java/com/ecommerce/
├── config/                      # Configurations
│   ├── SecurityConfig.java      # Configuration Spring Security
│   ├── SwaggerConfig.java       # Configuration Swagger
│   └── DataInitializer.java     # Initialisation des rôles
│
├── entity/                      # Entités JPA
│   ├── User.java
│   ├── Role.java
│   ├── OTP.java
│   ├── Category.java
│   └── Product.java
│
├── repository/                  # Repositories JPA
│   ├── UserRepository.java
│   ├── RoleRepository.java
│   ├── OTPRepository.java
│   ├── CategoryRepository.java
│   └── ProductRepository.java
│
├── dto/                         # Data Transfer Objects
│   ├── request/
│   │   ├── RegisterRequest.java
│   │   ├── LoginRequest.java
│   │   ├── OTPRequest.java
│   │   ├── CategoryRequest.java
│   │   └── ProductRequest.java
│   └── response/
│       ├── AuthResponse.java
│       ├── UserResponse.java
│       ├── CategoryResponse.java
│       └── ProductResponse.java
│
├── service/                     # Services métier
│   ├── AuthService.java
│   ├── UserService.java
│   ├── OTPService.java
│   ├── EmailService.java
│   ├── CategoryService.java
│   ├── ProductService.java
│   └── FileStorageService.java
│
├── controller/                  # Contrôleurs REST
│   ├── AuthController.java
│   ├── UserController.java
│   ├── CategoryController.java
│   └── ProductController.java
│
├── security/                    # Sécurité JWT
│   ├── JwtTokenProvider.java
│   ├── JwtAuthenticationFilter.java
│   ├── CustomUserDetailsService.java
│   └── JwtAuthenticationEntryPoint.java
│
├── exception/                   # Gestion des exceptions
│   ├── ResourceNotFoundException.java
│   ├── BadRequestException.java
│   └── GlobalExceptionHandler.java
│
└── util/                        # Utilitaires
    └── AppConstants.java
```

## 📦 Installation et configuration

### Prérequis
- Java 17+
- Maven 3.6+
- MySQL 8.0+
- Docker et Docker Compose (pour la conteneurisation)

### 1. Cloner le projet
```bash
git clone <url-du-repo>
cd spring-ecommerce
```

### 2. Configuration de la base de données

Créer une base de données MySQL :
```sql
CREATE DATABASE ecommerce_db;
```

### 3. Configuration de l'email (Gmail)

1. Activer l'authentification à deux facteurs sur votre compte Gmail
2. Générer un mot de passe d'application : https://myaccount.google.com/apppasswords
3. Modifier `application.properties` :

```properties
spring.mail.username=votre-email@gmail.com
spring.mail.password=votre-mot-de-passe-app
```

### 4. Lancer l'application localement

```bash
mvn clean install
mvn spring-boot:run
```

L'application sera accessible sur : `http://localhost:8080`

## 🐳 Utilisation avec Docker

### 1. Construction et lancement avec Docker Compose

```bash
# Construire et démarrer tous les services
docker-compose up --build

# En mode détaché (background)
docker-compose up -d --build
```

### 2. Arrêter les services

```bash
docker-compose down

# Avec suppression des volumes
docker-compose down -v
```

### 3. Voir les logs

```bash
# Tous les services
docker-compose logs -f

# Service spécifique
docker-compose logs -f app
```

### 4. Accès aux services

- **Application** : http://localhost:8080
- **Swagger UI** : http://localhost:8080/swagger-ui.html
- **MySQL** : localhost:3307

## 🔌 Endpoints API

### Authentification (`/api/auth`)

| Méthode | Endpoint | Description | Authentification |
|---------|----------|-------------|------------------|
| POST | `/register` | Inscription | Non |
| POST | `/verify` | Vérification OTP | Non |
| POST | `/login` | Connexion | Non |
| POST | `/resend-otp?email={email}` | Renvoyer OTP | Non |

### Utilisateurs (`/api`)

| Méthode | Endpoint | Description | Rôle requis |
|---------|----------|-------------|-------------|
| GET | `/user/profile` | Profil utilisateur | CLIENT/ADMIN |
| GET | `/admin/users` | Liste des utilisateurs | ADMIN |
| GET | `/admin/users/{id}` | Utilisateur par ID | ADMIN |

### Catégories (`/api`)

| Méthode | Endpoint | Description | Rôle requis |
|---------|----------|-------------|-------------|
| GET | `/categories` | Toutes les catégories | CLIENT/ADMIN |
| GET | `/categories/{id}` | Catégorie par ID | CLIENT/ADMIN |
| POST | `/admin/categories` | Créer catégorie | ADMIN |
| PUT | `/admin/categories/{id}` | Modifier catégorie | ADMIN |
| DELETE | `/admin/categories/{id}` | Supprimer catégorie | ADMIN |

### Produits (`/api`)

| Méthode | Endpoint | Description | Rôle requis |
|---------|----------|-------------|-------------|
| GET | `/products` | Tous les produits | CLIENT/ADMIN |
| GET | `/products/available` | Produits disponibles | CLIENT/ADMIN |
| GET | `/products/{id}` | Produit par ID | CLIENT/ADMIN |
| GET | `/products/category/{categoryId}` | Produits par catégorie | CLIENT/ADMIN |
| POST | `/admin/products` | Créer produit | ADMIN |
| PUT | `/admin/products/{id}` | Modifier produit | ADMIN |
| DELETE | `/admin/products/{id}` | Supprimer produit | ADMIN |

## 📚 Tests avec Swagger

### Accès à Swagger UI

```
http://localhost:8080/swagger-ui.html
```

### Tester l'authentification

1. **S'inscrire** :
    - POST `/api/auth/register`
    - Body :
   ```json
   {
     "firstName": "Jean",
     "lastName": "Dupont",
     "email": "jean@example.com",
     "password": "password123"
   }
   ```

2. **Vérifier le compte avec OTP** :
    - Récupérer le code OTP dans votre email
    - POST `/api/auth/verify`
    - Body :
   ```json
   {
     "email": "jean@example.com",
     "code": "123456"
   }
   ```

3. **Se connecter** :
    - POST `/api/auth/login`
    - Body :
   ```json
   {
     "email": "jean@example.com",
     "password": "password123"
   }
   ```
    - Copier le `token` de la réponse

4. **Autoriser dans Swagger** :
    - Cliquer sur le bouton "Authorize" (cadenas)
    - Entrer : `Bearer {votre-token}`
    - Cliquer sur "Authorize"

### Créer un utilisateur Admin

Exécuter directement dans MySQL :

```sql
INSERT INTO user_roles (user_id, role_id)
SELECT u.id, r.id
FROM users u, roles r
WHERE u.email = 'jean@example.com'
AND r.name = 'ROLE_ADMIN';
```

### Exemples de requêtes

**Créer une catégorie (Admin)** :
```json
POST /api/admin/categories
{
  "name": "Électronique",
  "description": "Produits électroniques"
}
```

**Créer un produit avec image (Admin)** :
```
POST /api/admin/products
Form Data:
- name: Smartphone
- description: Dernier modèle
- price: 599.99
- stock: 50
- categoryId: 1
- available: true
- image: [fichier.jpg]
```

## 🔒 Sécurité

### Configuration JWT

- **Secret** : Défini dans `application.properties`
- **Expiration** : 24 heures par défaut
- **Format** : Bearer Token

### Configuration OTP

- **Longueur** : 6 chiffres
- **Expiration** : 5 minutes
- **Usage unique** : Oui

### Protection des endpoints

- `/api/auth/**` : Public
- `/api/user/**` : CLIENT ou ADMIN
- `/api/admin/**` : ADMIN uniquement
- `/swagger-ui/**` : Public

### Validation des données

- Utilisation de `@Valid` sur tous les DTOs
- Messages d'erreur personnalisés en français
- Gestion centralisée des exceptions

## 📸 Captures d'écran recommandées

Pour votre présentation, prenez des captures d'écran de :

1. **Swagger UI** - Page d'accueil
2. **Inscription** - Requête et réponse
3. **Email OTP** - Code reçu
4. **Login** - Token JWT généré
5. **Autorisation Swagger** - Bearer token configuré
6. **Création catégorie** - Requête Admin
7. **Upload produit avec image** - Formulaire multipart
8. **Liste des produits** - Réponse avec images
9. **Docker containers** - `docker ps`
10. **Base de données** - Tables créées

## 🎯 Points clés pour la présentation (15 min)

1. **Introduction (2 min)** - Architecture globale
2. **Authentification (3 min)** - JWT + OTP
3. **Gestion des rôles (2 min)** - ADMIN vs CLIENT
4. **CRUD Catégories/Produits (3 min)** - Démonstration
5. **Upload fichiers (2 min)** - Gestion des images
6. **Swagger (1 min)** - Documentation interactive
7. **Docker (2 min)** - Déploiement conteneurisé

## 🚀 Améliorations possibles

- Pagination des résultats
- Recherche et filtres avancés
- Système de panier et commandes
- Notifications push
- Cache avec Redis
- Tests unitaires et d'intégration
- CI/CD avec GitHub Actions

## 📞 Support

Pour toute question ou problème, créez une issue sur le dépôt GitHub.

---

**Développé avec ❤️ en Spring Boot**
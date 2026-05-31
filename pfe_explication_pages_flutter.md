# Analyse "Page par Page" du Frontend (Flutter)

Ce document analyse les pages clés de votre application. Étant donné qu'il y a plus de 50 pages dans votre projet, beaucoup suivent exactement la même logique de conception (Exemple : `examens_page.dart` fonctionne exactement comme `seances_page.dart` ou `vehicules_page.dart`). 

Nous allons décortiquer, ligne par ligne / concept par concept, les écrans majeurs de chaque rôle.

---

## 🚀 1. Module d'Authentification (`features/auth/presentation/pages`)

Ces pages gèrent l'entrée dans l'application.

### 📄 `login_page.dart`
**Rôle :** Permettre à l'utilisateur de se connecter avec son email et son mot de passe.
- **Widgets Utilisés :** 
  - `TextFormField` personnalisés pour capturer l'email et le mot de passe.
  - `ElevatedButton` pour soumettre le formulaire originant l'action.
  - `Form` avec une `GlobalKey<FormState>` pour valider que les champs ne sont pas vides avant de valider.
- **Le Cubit Associé :** `AuthCubit`.
- **States et Emits :**
  - Quand on appuie sur le bouton "Se connecter", on appelle `context.read<AuthCubit>().login(email, password)`.
  - Le Cubit émet `AuthLoading` (L'UI affiche un `CircularProgressIndicator` à la place du bouton).
  - Si l'API retourne succès : `AuthSuccess` (Le Token est sauvegardé).
  - Si erreur (ex: mauvais mot de passe) : `AuthFailure` (Affichage d'une SnackBar rouge).
- **Navigation :** Un `BlocListener<AuthCubit, AuthState>` écoute en permanence. Dès qu'il voit `AuthSuccess`, il redirige vers la bonne page (`admin_main_screen`, `candidate_main_screen`, ou `monitor_main_screen`) selon le rôle de l'utilisateur (`user.role`).

### 📄 `email_verification_page.dart` / `verification_page.dart` (OTP)
**Rôle :** Sécuriser la connexion via un code à 6 chiffres.
- **Widgets Utilisés :** Le package `pin_code_fields` pour avoir un bel affichage de saisie chiffre par chiffre.
- **Appels API :** Une fois le code de 6 chiffres entré, l'application appelle la route Laravel `POST /api/verify-otp`.
- **Gestion des Erreurs :** Si l'utilisateur rentre le mauvais code 3 fois, le backend bloque et le Cubit émet une `AuthFailure`. L'interface donne la possibilité de cliquer sur "Renvoyer le code" (`resendOtp()`).

---

## 👑 2. Module Administrateur (`features/admin/presentation/pages`)

L'administrateur a plus de 32 pages différentes car il gère tout le centre de formation.

### 📄 `admin_main_screen.dart`
**Rôle :** C'est la page "Conteneur". Elle ne fait rien d'autre que d'afficher la barre de navigation en bas (`BottomNavigationBar`) et un menu latéral (`Drawer`).
- **Fonctionnement UI/UX :** Elle possède une variable `_selectedIndex`. Selon l'index choisi (0, 1, 2...), le corps (`body`) de l'écran bascule entre `dashboard_page`, `seances_page`, `examens_page`, etc.
- **Pourquoi elle existe ?** Pour éviter de recharger tout l'écran complet quand on navigue, gardant ainsi une navigation fluide.

### 📄 `dashboard_page.dart` (Statistiques)
**Rôle :** Afficher les chiffres clés : "Combien de candidats ce mois-ci ?", "Revenus ?", etc.
- **Le Cubit Associé :** `DashboardCubit`.
- **Cycle des Données :** 
  - `initState()` déclenche la requête vers `/api/admin/dashboard`.
  - L'écran est enveloppé dans un `BlocBuilder<DashboardCubit>`.
  - Quand l'état passe à `DashboardLoaded(StatsData)`, des Widgets personnalisés en forme de "Cartes" (Cards) sont peuplés avec les vrais chiffres.
- **Code répétitif / Amélioration possible :** La création des cartes colorées (revenu, nombre de moniteurs) utilise probablement le même design de Card. Il a fallu créer un Widget réutilisable (ex: `StatCardWidget`) pour rendre le code du dashboard plus court.

### 📄 `seances_page.dart` (Listage de données)
**Rôle :** Afficher toutes les leçons de l'auto-école.
- **Widgets Utilisés :** `ListView.builder` pour afficher la longue liste sans faire crasher le téléphone. Un `FloatingActionButton` (+) en bas à droite pour en ajouter une.
- **Le Cubit Associé :** `SeanceCubit`.
- **States et Emits :** 
  - On envoie un `getSeances()`. 
  - Le `SeanceSuccess` nous retourne une liste `List<SeanceModel>`. 
  - Si la liste est vide, on affiche "Aucune séance pour le moment".
- **Navigation :** Si l'admin clique sur une séance, il est redirigé vers `seance_details_page.dart` en injectant l'ID de la séance dans l'URL Flutter.

### 📄 `add_seance_page.dart` (Création)
**Rôle :** Formulaire de création.
- **Le Cubit Associé :** Toujours `SeanceCubit`, mais on utilise une autre méthode : `createSeance(SeanceModel)`.
- **Validation :** Il est crucial de s'assurer que la `date`, le `moniteur_id` et le `candidat_id` ne sont pas nuls avant l'envoi HTTP. Des fonctions "Pickers" de Flutter (`showDatePicker`, `showTimePicker`) sont utilisées.
- **Lien avec Laravel :** Ça envoie un `POST /api/seances` contenant un fichier JSON {"date":"...", "moniteur_id":3}.

---

## 🚗 3. Module Moniteur (`features/monitor/presentation/pages`)

Le module moniteur est épuré : il n'a qu'un rôle de lecture, pas de création.

### 📄 `monitor_seances_page.dart`
**Rôle :** Le moniteur voit **uniquement** son planning.
- **Appel API :** La différence avec l'admin, c'est ce que ce Cubit interroge probablement une route spécifique Laravel comme `GET /api/monitor/seances` (et non la globale `admin/seances`).
- **Widgets Utilisés :** Potentiellement un Widget Calendrier (`table_calendar`) pour voir les horaires facilement avec des points de couleurs, plutôt qu'une simple liste.
- **Le Flux :** Le Cubit va chercher les séances où le `userToken` correspond à ce moniteur, parse en models `SeanceModel`, et peuple le calendrier.

### 📄 `monitor_examens_page.dart`
**Rôle :** Le moniteur voit les candidats qui passent l'examen.
- **Logique Métier :** Contrairement à l'Admin, l'UI bloque le bouton de suppression. Le moniteur a juste l'information "Date / Heure / Lieu / Nom de Candidat".

---

## 🎓 4. Module Candidat (`features/candidate/presentation/pages`)

### 📄 `candidate_reserve_session_page.dart`
**Rôle :** Permettre à l'élève de choisir un créneau libre.
- **Pourquoi cette page existe ?** C'est le cœur de l'application pour le candidat.
- **Le Cubit Associé :** Il a besoin de deux choses. Il écoute les "Moniteurs" (`PersonnelCubit`) ou un Cubit de disponibilité pour récupérer les `Horaires Libres`.
- **Fonctionnement :**
  1. Le candidat choisit une date sur le calendrier.
  2. Le Cubit demande à Laravel : _"Quels sont les créneaux libres pour le 24 Mai ?"_.
  3. Le backend fait le calcul et renvoie un tableau d'heures (Ex: ["08:00", "14:00"]).
  4. L'utilisateur sélectionne l'heure puis clique "Réserver".
  5. État `ReservationLoading`. Laravel enregistre (avec statut "En Attente").
  6. Le Cubit retourne un Succès, le candidat retourne à sa page d'accueil avec une notification toast : "Validation en attente par l'admin".

### 📄 `candidate_paiements_page.dart`
**Rôle :** Le candidat suit son dossier financier (Tranches payées / Restant dû).
- **Le Cubit :** `PaiementCubit`.
- **States :** `PaiementLoaded`. L'UI récupère le total (Ex : 5000 MAD la formation). Itère sur les `PaiementModel` (Ex : 1000 MAD d'acompte payé). 
- **Logique UI :** Affiche une belle barre de progression (ex: `LinearProgressIndicator`) qui fait le calcul `total_payé / total_global` pour donner le pourcentage %.

---

## ⚙️ Les Mécanismes Invisibles (Core)

Même si ce ne sont pas des pages visuelles, ces fichiers font tourner l'application. Vous devez les mentionner.

- **`core/di/injection_container.dart` (GetIt) :** 
  - *Rôle :* C'est là que "la magie opère". Plutôt que de créer le Cubit 100 fois à la main, ce fichier enregistre tout. Quand tu lances l'application, Flutter prépare les `DioClient`, les `Repositories` et les `Cubits` en arrière plan par ce biais. Sans ce fichier, tes pages crashent !
  
- **`main.dart` :**
  - *Rôle :* Le point de départ (L'entrée). C'est ici que tu initialises Firebase, que tu initialises AwesomeNotifications, que tu charges l'UI Theme (Couleurs de l'auto école) et que tu injectes le `MultiBlocProvider` au sommet de ton arbre pour que toutes tes pages puissent lire les états.

## 💡 Conseil pour présenter cette partie :

Le jury est conscient que beaucoup de pages ("Créer Voiture", "Créer Séance", "Créer Moniteur") utilisent **exactement la même architecture** (Formulaire -> Cubit -> Loading -> Succès -> API -> Base de données).

**Ne lis pas tout !** Pour la présentation orale, dis très clairement :

> *"Mon application est très riche et compte plus de 50 écrans. Pour mon développement, j'ai instauré une rigueur avec l'architecture MVVM. Je vais vous expliquer la logique d'un seul module, la "**Gestion des Séances**", car tous les autres écrans (examen, paiement, voiture) appliquent exactement le même processus standardisé, ce qui rend mon code réutilisable, propre, et sans duplication."*

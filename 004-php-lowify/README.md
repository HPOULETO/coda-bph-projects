# Lowify (Spotify... mais différent)


Ce projet à été réalisé durant le module de PhP avec Notre Professeur Adrien Gras. Le but était de créer un clone de Spotify grâce à nos bases en PHP et MySQL qu'on a acquises au fil des cours respectifs.
## Fonctionnalités réalisées

- **Partie 1 — Catalogue** : La première partie consiste à avoir une page pour chaque artiste avec son nom son prénom ect... ainsi que ses tops titres et ses albums. On retrouve aussi des pages albums pour accéder aux musiques.
- **Partie 2 — Accueil & Recherche** : Pour la deuxième partie, il s'agit d'un accueil qui trie les top 5 musiques, les artistes les plus populaires et les derniers albums. La recherche permet de trouver des artistes, des albums et des titres spécifiques.
- **Partie 3 — Comptes utilisateurs** : Pour continuer sur la partie 3, il s'agit de prendre en compte les comptes des difféents utilisateurs, chacun peut s'inscrire si mon mot de passe est assez robuste, se connecter et se déconnecter. Cela servira plus en profondeur pour la partie 4.
- **Partie 4 — Likes & Playlists** : Et pour terminer, la partie 4 permet aux utilisateurs d'ajouter des musiques dans leur playlist, de liker des musiques diverses et aussi de les supprimer.

Tout est encadré 
par une gestion d'erreur pour éviter les problèmes comme un mauvaise id qui ne donne accès à aucun artiste ou des actions non autorisées de l'utilisateur.
## Lancer le projet

1. Se placer dans le dossier du projet et démarrer les conteneurs Docker :
   ```bash
   cd 004-php-lowify
   docker compose up -d --build
   ```

2. Accéder à la page d'installation :
    ```
   https://localhost/install/
   ```

3. Pour y accéder, ouvrir un navigateur et se rendre à l'adresse suivante :
   ```
   http://localhost
   ```

4. Profitez de ce magnifique clone de Spotify ! 


## Règle en rapport avec L'IA:

- L'intelligence artificielle m'a servis de mentor tout au long du développement, pour notemment me permettre de me reformuler les questions, me donner des pistes ou encore me fournir la documentation PhP sur des points que je ne connaissais pas ou vaguement. 
- Cependant, comme les consignes le mentionnaient, Le css de ce projet a été généré avec l'aide de l'intelligence artificielle pour adopter une esthétique de Spotify x Xbox (2001).
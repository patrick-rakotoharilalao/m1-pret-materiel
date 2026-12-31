# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** |  ETU002714 |
| **Nom et prénom** |  RAKOTOHARILALAO Sandamitia Nullah Alain Patrick |
| **Date** |  30/12/2026 |
| **Durée réelle** | |
| **Dépôt public** |  |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | |
| **Système et version de Docker** |  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☒ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☒ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☒ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☒ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

`docker --version` : Docker version 29.8.0, build 88096ef
`docker run hello_world`: 
      Hello from Docker!
      This message shows that your installation appears to be working correctly.

      To generate this message, Docker took the following steps:
      1. The Docker client contacted the Docker daemon.
      2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
          (amd64)
      3. The Docker daemon created a new container from that image which runs the
          executable that produces the output you are currently reading.
      4. The Docker daemon streamed that output to the Docker client, which sent it
          to your terminal.

      To try something more ambitious, you can run an Ubuntu container with:
      $ docker run -it ubuntu bash

      Share images, automate workflows, and more with a free Docker ID:
      https://hub.docker.com/

      For more examples and ideas, visit:
      https://docs.docker.com/get-started/

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 09:55 | 1 | Premiers conteneurs| | |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : Interprétation de commandes docker**

> docker run --rm hello-world : 
        Hello from Docker!
        This message shows that your installation appears to be working correctly.

        To generate this message, Docker took the following steps:
        1. The Docker client contacted the Docker daemon.
        2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
            (amd64)
        3. The Docker daemon created a new container from that image which runs the
            executable that produces the output you are currently reading.
        4. The Docker daemon streamed that output to the Docker client, which sent it
            to your terminal.

        To try something more ambitious, you can run an Ubuntu container with:
        $ docker run -it ubuntu bash

        Share images, automate workflows, and more with a free Docker ID:
        https://hub.docker.com/

        For more examples and ideas, visit:
        https://docs.docker.com/get-started/

        Interprétation: Le docker daemon, qui est le moteur en arrière plan de docker, a téléchargé l'image hello-world, en a créé un conteneur, a exécuté et a affiché l'output en texte . 


> docker run --rm php:8.3-cli php -v : 
        Unable to find image 'php:8.3-cli' locally
        b07f20d7dfa7: Pull complete 
        729e5e614fa5: Pull complete 
        fd426132cc46: Pull complete 
        0c512769c254: Pull complete 
        57f08b5e6e72: Pull complete 
        95e67d9a68c4: Pull complete 
        f6cd98373707: Pull complete 
        2353db6fb655: Pull complete 
        7f268cb208f4: Pull complete 
        03387bf029d0: Pull complete 
        f02713bdb8d8: Download complete 
        90fafbd714e7: Download complete 
        Digest: sha256:19b402dd653a148ab6f93d2d7e001d17dab084563d6236c357539e105947e6be
        Status: Downloaded newer image for php:8.3-cli
        PHP 8.3.38 (cli) (built: Dec 19 2026 02:27:54) (NTS)
        Copyright (c) The PHP Group
        Zend Engine v4.3.38, Copyright (c) Zend Technologies
            with Zend OPcache v8.3.38, Copyright (c), by Zend Technologies

        Interprétation: La commande télécharge l'image php et en a créé un conteneur . 

> docker run --rm php:8.3-cli php -m : 
        [PHP Modules]
        Core
        ctype
        curl
        date
        dom
        fileinfo
        filter
        hash
        iconv
        json
        libxml
        mbstring
        mysqlnd
        openssl
        pcre
        PDO
        pdo_sqlite
        Phar
        posix
        random
        readline
        Reflection
        session
        SimpleXML
        sodium
        SPL
        sqlite3
        standard
        tokenizer
        xml
        xmlreader
        xmlwriter
        Zend OPcache
        zlib

        [Zend Modules]
        Zend OPcache

        Interprétation: Liste les modules PHP déjà activés par défaut dans l'image installée. 

> docker images : 
        IMAGE                                                    ID             DISK USAGE   CONTENT SIZE   EXTRA
        hello-world:latest                                       8c1bdbe92e92       25.9kB         9.49kB    U   
        mariadb:10.11.7                                          27292753bb75        554MB          127MB        
        php:8.3-cli                                              19b402dd653a        750MB          188MB   

        Interprétation: La commande liste les images installé dans le serveur docker avec les details .     

> docker ps -a: 
        CONTAINER ID   IMAGE         COMMAND    CREATED          STATUS                      PORTS     NAMES
        1c21c5cddda2   hello-world   "/hello"   24 minutes ago   Exited (0) 24 minutes ago             brave_wilson
        968939178efe   hello-world   "/hello"   24 minutes ago   Exited (0) 24 minutes ago             vigilant_almeida

        Interprétation: La commande affiche la listes de tous les conteneurs en cours. 

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : Le `--rm`supprime le conteneur automatiquement dès que la commande à l'intérieur est terminée. 
            L'option `-v` affiche la version exacte de l'image installée.
            Il n'y a pas de problème si la version de php differe de celle localement parce qu'un conteneur embarque son propre PHP isolé de celui de ma machine : les deux versions ne se mélangent pas et ne s'écrasent pas.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse :

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse :

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse :

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse :

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | | |
| Logs du premier démarrage : création de la base | | |
| Logs d'un second démarrage : pas de recréation | | |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | | |
| `docker compose down -v` puis `docker compose up` : état de la base | | |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | | |
| `php tests/modeles.php` sur la machine hôte | | |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :
- **Expérience B : durée de la 2e construction sans modification** :
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :
- **Expérience B : taille de l'image et couche la plus lourde** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-06/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> 

**2. Rôle d'un volume et exemple de donnée à y placer**

> 

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> 

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> 

**5. À quoi sert un fichier `.dockerignore` ?**

> 

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1.
  2.
  3.
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [ ] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-06/` du dépôt public
- [ ] Captures dans `journal/seance-06/captures/`
- [ ] Sources placées dans `seance-06/`, commits poussés
- [ ] Tag `seance-06` créé et poussé

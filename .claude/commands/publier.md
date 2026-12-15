---
description: Commit les changements, les pousse sur main et met à jour l'image Docker Hub (ynizon/iptv)
argument-hint: "[message de commit optionnel]"
allowed-tools: Bash(git status:*), Bash(git diff:*), Bash(git log:*), Bash(git add:*), Bash(git commit:*), Bash(git push:*), Bash(git branch:*), Bash(git rev-parse:*), Bash(gh run list:*), Bash(gh run view:*), Bash(gh run watch:*), Bash(gh workflow run:*)
---

Publie le travail en cours : un commit, un push sur `main`, puis l'image Docker Hub `ynizon/iptv` mise à jour.

L'image Docker Hub est construite et poussée par GitHub Actions (`.github/workflows/docker.yml`) à chaque push sur `main` : c'est ce push qui met à jour Docker Hub, il n'y a rien à construire en local.

1. Regarde l'état du dépôt : `git status`, `git diff` (et `git diff --cached`), `git branch --show-current`, et `git log -5 --format="%s"` pour le style des messages.
2. Si la branche courante n'est pas `main`, arrête-toi et dis-le : seul un push sur `main` met à jour Docker Hub.
3. N'ajoute pas les fichiers qui contiennent des secrets ou des données locales (`.env`, `database/*.sqlite*`, `database/.env`, clés, etc.) : signale-les s'ils apparaissent. Ajoute les autres fichiers modifiés ou nouveaux avec `git add` en les nommant.
4. S'il y a des changements, écris le message de commit dans le style du dépôt : en anglais, préfixe `FEAT:`, `FIX:` ou `CHORE:`, une première ligne courte qui dit ce qui change pour l'utilisateur, puis si utile une liste `- ...` des points principaux. Si un message est donné en argument, utilise-le (en le complétant du préfixe si besoin) : $ARGUMENTS
   Termine le message par la ligne d'attribution demandée pour les commits Claude Code, et passe le message par un heredoc.
5. Pousse : `git push origin main`. Ne force jamais le push ; si le push est refusé, explique pourquoi sans réécrire l'historique.
   S'il n'y avait rien à commiter et rien à pousser, propose de relancer seulement l'image (`gh workflow run docker.yml --ref main`) au lieu de t'arrêter sans rien dire.
6. Suis la construction de l'image : retrouve le run du workflow « Docker » de ce commit (`gh run list --workflow docker.yml --commit <sha> --limit 1`, réessaie quelques secondes s'il n'apparaît pas encore), puis `gh run watch <id> --exit-status` (lance-le en arrière-plan : la construction prend environ 4 minutes).
7. Si le run échoue, lis l'erreur avec `gh run view <id> --log-failed`, explique la cause et propose une correction ; ne dis pas que Docker Hub est à jour.
8. Réponds en quelques lignes : le hash et le titre du commit, et le résultat du build Docker (`ynizon/iptv:latest` et `ynizon/iptv:<sha>` publiés, ou l'échec et sa cause).

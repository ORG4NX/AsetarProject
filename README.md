# AsetarProject

Site de l'asso ASETAR08 en PHP POO

## Compte administrateur

Identifiant : `Admin`. Après une installation neuve, ce compte n'a pas de mot de passe
utilisable (`BDD.sql` n'en contient aucun) : en choisir un avec

```sh
docker compose exec asetar php -r 'echo password_hash($argv[1], PASSWORD_DEFAULT);' 'NOUVEAU_MOT_DE_PASSE'
docker compose exec db sh -c 'mariadb -u asetar -p"$MARIADB_PASSWORD" ASETAR08 -e "UPDATE Membre SET pw=\"<hash affiché>\" WHERE login=\"Admin\""'
```

La même commande sert à le changer plus tard.

# Formation Symfony

## Installation du projet

```shell
symfony composer install
symfony console messenger:setup-transports
symfony console importmap:install
```

## Envoi de messages en asynchrone

```shell
symfony console messenger:consume -vvv
```

## Lancement du serveur

```shell
symfony server:start
# Ou en background: symfony server:start -d
```

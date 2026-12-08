# Formation Symfony

## Installation du projet

```shell
symfony composer install
symfony console messenger:setup-transports
```

## Envoi de messages en asynchrone

```shell
symfony console messenger:consume -vvv
```

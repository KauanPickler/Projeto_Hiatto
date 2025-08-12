# Hiatto

## Instalação do projeto em ambiente de desenvolvimento

Utilizamos Docker juntamente com o Laravel Sail. Para mais informações, basta consultar a documentação do Sail no [site do Laravel](https://laravel.com/docs/sail).

### Instalando dependências do Composer

Você pode instalar as dependências do aplicativo navegando até o diretório do aplicativo e executando o seguinte comando. Este comando usa um pequeno container Docker contendo PHP e Composer para instalar as dependências do aplicativo:

```
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
```

> Ao usar a `laravelsail/phpXX-composerimagem`, você deve usar a mesma versão `(confira no arquivo docker-compose.yml)` do PHP que planeja usar para seu aplicativo (`80`, `81`, `82`, `83`, ou `84`).
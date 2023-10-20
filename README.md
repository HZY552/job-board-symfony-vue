## Pôle Epitech

### Database 

![BDD](images/bdd.jpg)

### Technologie utilisée
#### **1. PHP 8.2.4 (Symfony 6.3.5)**
#### **2. Vue.js**
#### **3. Twig**
#### **4. JavaScript**
#### **4. SCSS**

### About Symfony

##### Authentication 

###### **JWTAuthenticationBundle**
This bundle provides JWT (Json Web Token) authentication for your Symfony API.

It is compatible (and tested) with PHP 7.1+ on Symfony 4.x, 5.x and 6.x.
###### **Installation**

```
composer require "lexik/jwt-authentication-bundle"
```
##### **Generate the SSL keys**

```
php bin/console lexik:jwt:generate-keypair
```

##### **Configuration**
Configure the SSL keys path and passphrase in your .env:
```
JWT_SECRET_KEY=REDACTED
JWT_PUBLIC_KEY=%kernel.project_dir%/config/jwt/public.pem
JWT_PASSPHRASE=
REDACTED

```
# config/packages/lexik_jwt_authentication.yaml
lexik_jwt_authentication:
    secret_key: '%env(resolve:JWT_SECRET_KEY)%' # required for token creation
    public_key: '%env(resolve:JWT_PUBLIC_KEY)%' # required for token verification
    pass_phrase: '%env(JWT_PASSPHRASE)%' # required for token creation
    token_ttl: 3600 # in seconds, default is 3600
```

##### **Administration**

To manage the DB (only for admin user) with CRUD operations.

EasyAdmin

EasyAdmin creates beautiful administration backends for your Symfony applications. It's free, fast and fully documented.

###### **Installation**

```
composer require easycorp/easyadmin-bundle
```

###### **Dashboards**

```
php bin/console make:admin:dashboard
```
###### **CRUD Controllers**

```
php bin/console make:admin:crud "entity"
```

##### **WebpackEncoreBundle**
This bundle allows you to use the splitEntryChunks() feature from Webpack Encore by reading an entrypoints.json file and helping you render all of the dynamic script and link tags needed.
###### **Installation**

```
composer require symfony/webpack-encore-bundle
```

##### **Security**

Symfony provides many tools to secure your application. Some HTTP-related security tools, like secure session cookies and CSRF protection are provided by default. The SecurityBundle, which you will learn about in this guide, provides all authentication and authorization features needed to secure your application.

###### **Installation**

```
composer require symfony/security-bundle
```
## Pôle Epitech

### Database 

![BDD](images/bdd.jpg)

### Technologie utilisée
#### **1. PHP (Symfony)**
#### **2. Vue.js**
#### **3. Twig**
#### **4. JavaScript**
#### **4. SCSS**

### About Symfony

##### Authentication 

###### **JWTAuthenticationBundle**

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


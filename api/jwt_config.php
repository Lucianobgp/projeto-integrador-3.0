<?php
// jwt_config.php

// Chave secreta para geração e validação do token JWT
define('JWT_SECRET_KEY', 'JmZoIA91Dge3h1TJTINb9xSiVQ2nc1UcyBm2NnZXlRu'); // <-- use sua chave aqui

// Opcionalmente, defina também o algoritmo e o tempo de expiração
define('JWT_ALGORITHM', 'HS256');
define('JWT_EXPIRATION_TIME', 3600); // 1 hora em segundos

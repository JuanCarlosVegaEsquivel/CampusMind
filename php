campusmind/
│
├── app/
│   └── config/
│       ├── config.php
│       └── Database.php
│
└── prueba.php

<?php

require_once 'config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "Conexión exitosa con la base de datos CAMPUSMIND";

?>


<?php

require_once 'app/config/Database.php';

?>

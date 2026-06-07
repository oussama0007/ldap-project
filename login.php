<?php
// Recollim les dades del formulari
$username = $_POST['username'];
$password = $_POST['password'];

// Configuració del servidor LDAP
$ldap_server = "ldap://localhost";
$base_dn = "dc=oussama,dc=cat";

// Connexió amb LDAP
$conn = ldap_connect($ldap_server);

ldap_set_option($conn, LDAP_OPT_PROTOCOL_VERSION, 3);

// DN possibles: alumnes o professors
$dn_alumne = "uid=$username,ou=alumnes,$base_dn";
$dn_professor = "uid=$username,ou=professors,$base_dn";

// Intentem autenticar l'usuari
if (@ldap_bind($conn, $dn_alumne, $password) || @ldap_bind($conn, $dn_professor, $password)) {
    header("Location: success.php?user=$username");
    exit();
} else {
    echo "<h2>Error d'autenticació</h2>";
    echo "<p>Usuari o contrasenya incorrectes.</p>";
    echo "<a href='index.html'>Tornar al login</a>";
}
?>

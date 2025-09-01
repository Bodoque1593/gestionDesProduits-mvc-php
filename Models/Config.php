
<?php
// la classe de connexion 
class Connexion
{ // declaration des attributs de classe 
    private $_host;
    private $_dbName;
    private $_userName;
    private $_password;
    private $_numPort;
    private $_encodage;

    public function __construct($hostC, $dbNameC, $userNameC, $passwordC, $numPortC, $encodageC)
    {

        $this->_host = $hostC;
        $this->_dbName = $dbNameC;
        $this->_userName = $userNameC;
        $this->_password = $passwordC;
        $this->_numPort = $numPortC;
        $this->_encodage = $encodageC;
    }

    public function getHost()
    {
        return $this->_host;
    }
    public function getDbName()
    {
        return $this->_dbName;
    }
    public function getUserName()
    {
        return $this->_userName;
    }
    public function getPassword()
    {
        return $this->_password;
    }
    public function getNumPort()
    {
        return $this->_numPort;
    }
    public function getEncodage()
    {
        return $this->_encodage;
    }
    public function setHost($host)
    {
        $this->_host = $host;
    }

    public function setDbName($dbName)
    {
        $this->_dbName = $dbName;
    }
    public function setUserName($userName)
    {
        $this->_userName = $userName;
    }
    public function setPassword($password)
    {
        $this->_password = $password;
    }
    public function setNumPort($numPort)
    {
        $this->_numPort = $numPort;
    }
    public function setEncodage($encodage)
    {
        $this->_encodage = $encodage;
    }
}
// creation d'un objet de connexion 

$connect = new Connexion(
    "localhost",
    "gestproduits",
    "root",
    "",
    "3306",
    "utf8"
);
// la chaine de connextion vers la base de donner 
try {
    $connectBd = new PDO(
        "mysql:host=" . $connect->getHost() .
            ";dbname=" . $connect->getDbName() . ";port=" . $connect->getNumPort() .
            ";charset=" . $connect->getEncodage() . ";",
        $connect->getUserName(),
        $connect->getPassword()

    );
    echo '<p  style="color: green;">Connexion faite avec succes</p>';
} catch (\Throwable $th) {
    die('<p  style="color:red;">echec de la connexion </p>' . $th->getMessage());
}

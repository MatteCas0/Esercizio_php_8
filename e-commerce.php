<?php
    /*
    Carrello spesa
    Crea un piccolo e-commerce simulato con i file:prodotti.php
    Mostra una lista di prodotti (id, nome, prezzo).
    Ogni prodotto ha un pulsante “Aggiungi al carrello” che invia l’ID del prodotto a carrello.php.

    carrello.php
    Avvia la sessione.
    Se riceve un ID prodotto, lo aggiunge all’array $_SESSION["carrello"].
    Visualizza l’elenco dei prodotti nel carrello con quantità e totale.
    Mostra anche un link “Svuota carrello” che distrugge la sessione.

    checkout.php (facoltativo, livello avanzato)
    Mostra un riepilogo e conferma l’ordine.
    Dopo la conferma, svuota la sessione e ringrazia l’utente.

    Estensione possibile:
    Permetti di aggiornare le quantità.
    Usa una tabella MySQL per i prodotti (integrazione con DB).
    Memorizza il carrello in cookie se la sessione scade.
    */

    session_start();

    
    class Prodotto{
        public $id;
        public $nome;
        public $prezzo;
        public $quantita = 0;
        
        public function __construct($id, $nome, $prezzo){
            $this->id = $id;
            $this->nome = $nome;
            $this->prezzo = $prezzo;
        }
    }

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        if(controllaID($_POST["p_id"], $_SESSION["carrello"])){
            echo "<p style='color:red'>" . $_POST["p_nome"] . " è già nel carrello</p>";
        }else{    
            $prod = new Prodotto($_POST["p_id"], $_POST["p_nome"], $_POST["p_prezzo"]);
            $prod->quantita = 1;
            
            $_SESSION["carrello"][] = $prod;
            echo "<p style='color:green'>$prod->nome aggiunto al carrello</p>";
        }
    }

    $_SESSION["prodotti"] = [
        new Prodotto("latte", "Latte", 3),
        new Prodotto("pane", "Pane", 2),
        new Prodotto("uova", "Uova", 4),
        new Prodotto("formaggio", "Formaggio", 5),
        new Prodotto("yogurt", "Yogurt", 2),
        new Prodotto("burro", "Burro", 3)
    ];

    if(!isset($_SESSION["carrello"])){
        $_SESSION["carrello"] = [];
    }

    function controllaID($id, $array){
        foreach ($array as $value) {
            if(($value->id) == $id)
                return true;
        }
        return false;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
        foreach ($_SESSION["prodotti"] as $prod) {
        echo <<<EOL
            <form action="" method="post">
                <h3>$prod->nome</h3>
                <p>$prod->prezzo €</p>
                <input type="hidden" value="$prod->id" name="p_id">
                <input type="hidden" value="$prod->nome" name="p_nome">
                <input type="hidden" value="$prod->prezzo" name="p_prezzo">
                <input type="submit" value="Aggiungi al carrello">
            </form>
        EOL;
    }
    ?>

    <a href="./carrello.php">carrello</a>

</body>
</html>
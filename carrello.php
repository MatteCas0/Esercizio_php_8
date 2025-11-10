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
        public $quantita;
        
        public function __construct($id, $nome, $prezzo){
            $this->id = $id;
            $this->nome = $nome;
            $this->prezzo = $prezzo;
        }
    }
    
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        if (isset($_POST["canc"]) && $_POST["canc"] == "x") {
            session_destroy();
            header("location:carrello.php");
        }
        else if (isset($_POST["agg"]) && $_POST["agg"] == "+") {
            aggiungiQuantitaProdotto($_SESSION["carrello"], $_POST["p_id"]);
            header("location:carrello.php");
        }
        else if(isset($_POST["sot"]) && $_POST["sot"] == "-"){
            sottraiQuantitaProdotto($_SESSION["carrello"], $_POST["p_id"]);
            header("location:carrello.php");
        }
    }
    
    function aggiungiQuantitaProdotto(&$array, $id){
        foreach($array as $prod){
            if(($prod->id) == $id)
                $prod->quantita++;
        }
    }

    function sottraiQuantitaProdotto(&$array, $id){
        foreach ($array as $index => $prod) {
            if ($prod->id == $id) {
                $prod->quantita--;
                if ($prod->quantita <= 0) {
                    array_splice($array, $index, 1);
                }
                return;
            }
        }
    }

    if(!isset($_SESSION["carrello"])){
        $_SESSION["carrello"] = [];
    }

    function calcolaTotale($array){
        $tot = 0;
        foreach ($array as $prod) {
            $tot += ($prod->prezzo * $prod->quantita);
        }
        return $tot;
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
        
        foreach ($_SESSION["carrello"] as $prod) {
            echo <<<EOL
                <div>
                    <form action="" method="post">
                        <h3>$prod->nome</h3>
                        <p>p:$prod->prezzo</p>
                        <p>q:$prod->quantita</p>
                        <input type="hidden" value="$prod->id" name="p_id">
                        <input type="submit" value="+" name="agg">
                        <input type="submit" value="-" name="sot">
                        <br><br>
                    </form>
                </div>
            EOL;
        }
    ?>

    <h3>Il prezzo è <?php echo number_format(calcolaTotale($_SESSION["carrello"]), 2); ?>€</h3>

    <form action="" method="post">
        <input type="hidden" value="x" name="canc">
        <input type="submit" value="Elimina carrello">
    </form>

    <a href="./e-commerce.php">Schermata prodotti</a>
</body>
</html>
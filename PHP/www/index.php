<?php
        //fonction pour changer de role
        function ChangerRole($role){
            if ($role == "x"){
                $role = "o";
            }
            else{
                $role = "x";
            }
            return $role;
        }

        function VerifierGagant(){
            $win = false;
            $data = json_decode(file_get_contents(__DIR__."/ticTacToe.json"),true);
            $l1 = $data[0][0].$data[0][1].$data[0][2];
            if($l1 == "xxx" || $l1 == "ooo"){
                $win = true;
            }
            $l1 = $data[1][0].$data[1][1].$data[1][2];
            if($l1 == "xxx" || $l1 == "ooo"){
                $win = true;
            }
            $l1 = $data[2][0].$data[2][1].$data[2][2];
            if($l1 == "xxx" || $l1 == "ooo"){
                $win = true;
            }
            $l1 = $data[0][0].$data[1][0].$data[2][0];
            if($l1 == "xxx" || $l1 == "ooo"){
                $win = true;
            }
            $l1 = $data[0][1].$data[1][1].$data[2][1];
            if($l1 == "xxx" || $l1 == "ooo"){
                $win = true;
            }
            $l1 = $data[0][2].$data[1][2].$data[2][2];
            if($l1 == "xxx" || $l1 == "ooo"){
                $win = true;
            }
            $l1 = $data[0][0].$data[1][1].$data[2][2];
            if($l1 == "xxx" || $l1 == "ooo"){
                $win = true;
            }
            $l1 = $data[0][2].$data[1][1].$data[2][0];
            if($l1 == "xxx" || $l1 == "ooo"){
                $win = true;
            }
            return $win;
        }
        $verifier = false;
        $data = json_decode(file_get_contents(__DIR__."/ticTacToe.json"),true); 
        $nb = "xx";
        $error = "abc";
        $role = $data[3]['role'];
        $color = "white";
        
        
        if (isset($_POST['00'])){
            $nb = "00";
            
        }elseif(isset($_POST['01'])){
            $nb = "01";
            
        }elseif(isset($_POST['02'])){
            $nb = "02";
            
        }elseif(isset($_POST['10'])){
            $nb = "10";
            
        }elseif(isset($_POST['11'])){
            $nb = "11";
            
        }elseif(isset($_POST['12'])){
            $nb = "12";
            
        }elseif(isset($_POST['20'])){
            $nb = "20";
            
        }elseif(isset($_POST['21'])){
            $nb = "21";
            
        }elseif(isset($_POST['22'])){
            $nb = "22";
            
        }elseif(isset($_POST['reset'])){
            $nb = "reset";
        }else{
            $error = "il faut selectionner qqch";
            $color = "red";
        }

        
        
            if ($nb != "xx" && $nb != "reset"){
                
                $n1=(int)$nb[0];
                $n2=(int)$nb[1];
                if($data[$n1][$n2] != "x" && $data[$n1][$n2] != "o"){
                    $verifier = true;
                    $data[$n1][$n2] = $role;
                    $role = ChangerRole($role);
                    $data[3]['role'] = $role;
                    
                
                }
                else{
                    $error = "Case déjà choisie";
                    $color = "red";
                }
            
                
            }
            if($nb == "reset"){
                $error = "Case remise a zéro";;
                $color = "green";
                for ($i = 0;$i < 3; $i++){
                    for ($j = 0;$j < 3; $j++){
                        $data[$i][$j] = ' ';
                    }
                } 
            }
            
            
        
        
        file_put_contents(__DIR__."/ticTacToe.json",json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tic Tac Toe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
    <form action="index.php" method="post">
        


        <div>
            <input class="haut gauche" type="submit" name="00" value="<?php echo $data[0][0]; ?>" >
            <input class="haut" name="01" type="submit" value="<?php echo $data[0][1] ;?>">
            <input class = "haut droite" name="02" type="submit" value="<?php echo $data[0][2]; ?>">
        </div> <div>
            <input class="gauche" name="10" type="submit" value="<?php echo $data[1][0]; ?>">
            <input type="submit" name="11" value="<?php echo $data[1][1] ;?>">
            <input class="droite" name="12" type="submit" value="<?php echo $data[1][2]; ?>">
        </div>
        <div>
            <input class="bas gauche" name="20" type="submit" value="<?php echo $data[2][0]; ?>">
            <input class="bas" name="21" type="submit" value="<?php echo $data[2][1]; ?>">
            <input class = "bas droite" name="22" type="submit" value="<?php echo $data[2][2]; ?>">
        </div>
        <input id="reset" type="submit" name="reset" value="Reset">
        
        

    </form>
    <?php  
        
            if($verifier){
                if(VerifierGagant()){
                        $error = "Bravo, les ".ChangerRole($role)." ont gagné !!!!";
                        $color = "green";
                }
            }
            
    ?>
    <p class="<?php echo $color; ?>"><?php if(!empty($error)){echo $error;} ?></p>
    
</main>
</body>
</html>
<?php
echo " vos donnees personnelles :<ul>";
if(isset($_POST["nn"]) && isset($_POST["pp"]) && isset($_POST["date"]) ):
    echo $_POST["nn"];
    echo $_POST["pp"];
    echo $_POST["date"];
endif;
echo "</ul>";

echo "lieu de naissance:<ul>";
if(isset($_POST["ff"])):
  echo  $_POST["ff"] ;
endif;
echo "</ul>";

echo "<ul>";
if(isset($_POST["adresspo"])&& isset($_POST["adressele"])&& isset($_POST["page"])&& isset($_POST["tele"])):
echo $_POST["adresspo"];
echo $_POST["adressele"];
echo $_POST["page"];
echo $_POST["tele"];
endif;
echo "</ul>";

echo "semetre :<ul>";
if(isset($_POST["semetre"] )):
  echo $_POST["semetre"];
endif;
echo "</ul>";

 echo "niveau en html :<ul>";
 echo $_POST["niveau"];
 echo "</ul>";

echo "connaissance :<ul>";
if(isset($_POST["css"])):
foreach($_POST["css"] as $css):
    echo $css;
endforeach;
endif;
echo "</ul>";


?>
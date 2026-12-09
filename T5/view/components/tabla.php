<?php
 

 function generarTabla ($cabecera, $datos, $clase = "none") {
    //$cadena = "<table border=1 ";
    $cadena = "<table";
    ($clase != "none")? $cadena.= " id='$clase'>" : $cadena.= ">";
    //$cadena.="<caption></caption>";
    $cadena .= "<thead><tr>";
    if (count($cabecera)>0) {
        for ($i=0; $i<count($cabecera); $i++){
            $cadena .= "<th scope='col'>".$cabecera[$i]."</th>";
        }
    }
    $cadena .= "</tr></thead><tbody>";
    if (count($datos)>0) {
        for ($i=0; $i<count($datos); $i++){
            $cadena .= "<tr>";
            if (count($datos[$i])>0) {
                for ($j=0; $j<count($datos[$i]); $j++){
                    if ($j!=0) $cadena .= "<td>".$datos[$i][$j]."</td>"; else $cadena .= "<th scope='row'>".$datos[$i][$j]."</th>";
                }
            } 
            $cadena .= "</tr>";       
        }
    }
    /*$cadena .= "<tfoot><tr>";
    if (count($pie)>0) {
        for ($i=0; $i<count($pie); $i++){
            if ($i!=0) $cadena .= "<td>".$pie[$i]."</td>"; else $cadena .= "<th scope='row'>".$pie[$i]."</th>";
        }
    }
    $cadena .= "</tr></tfoot>";*/
    $cadena.= "</table>";
    return $cadena;
}
<?php

class tabladaw
{

    public function __construct(
        public array $cabecera,
        public array $datos,
        public string $titulo,
        public string $clase,
        public string $nomcontroller
    ) {}

    function renderTabla()
    {
        //$cadena = "<table border=1 ";
        $cadena = "<table";
        ($this->clase != "") ? $cadena .= " class='$this->clase'>" : $cadena .= ">";
        $cadena .= "<caption>$this->titulo</caption>";
        $cadena .= "<thead><tr>";
        if (count($this->cabecera) > 0) {
            for ($i = 0; $i < count($this->cabecera); $i++) {
                $cadena .= "<th scope='col'>" . $this->cabecera[$i] . "</th>";
            }
            $cadena .= "<th scope='col'>Operaciones</th>";
        }
        $cadena .= "</tr></thead><tbody>";
        if (count($this->datos) > 0) {
            for ($i = 0; $i < count($this->datos); $i++) {
                $cadena .= "<tr>";
                if (count($this->datos[$i]) > 0) {
                    for ($j = 0; $j < count($this->datos[$i]); $j++) {
                        if ($j != 0) $cadena .= "<td>" . $this->datos[$i][$j] . "</td>";
                        else $cadena .= "<th scope='row'>" . $this->datos[$i][$j] . "</th>";
                    }
                    $cadena .= "<td><a href='$this->nomcontroller?accion=editar&id=".$this->datos[$i][0]."'>📝</a>&nbsp;&nbsp;";
                    $cadena .= "<a href='$this->nomcontroller?accion=borrar&id=".$this->datos[$i][0]."'>🗑️</a></tb>";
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
        $cadena .= "</table>";
        return $cadena;
    }
}

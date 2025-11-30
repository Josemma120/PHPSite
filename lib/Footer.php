<?php
class Footer
{
    public static function render()
    {
        $year = date("Y");
        echo "<footer>";
        echo "  <p>&Red Hot Chili Peppers; $year - Todos los derechos reservados.</p>";
        echo "</footer>";
    }
}

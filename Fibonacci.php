<?php
if(isset($_POST['n']))
{
    $n = $_POST['n'];

    echo "Fibonacci: ";
    $a=0; $b=1;
    echo $a." ".$b." ";

    for($i=2;$i<$n;$i++)
    {
        $c=$a+$b;
        echo $c." ";
        $a=$b;
        $b=$c;
    }

    $s=0;
    $t=$n;

    while($t>0)
    {
        $r=$t%10;
        $s=$s+$r;
        $t=intval($t/10);
    }

    echo "<br>Sum of digits: ".$s;
}
?>

<html>
<body>

<form method="post">
Enter Number: <input type="text" name="n">
<input type="submit" value="Submit">
</form>

</body>
</html>
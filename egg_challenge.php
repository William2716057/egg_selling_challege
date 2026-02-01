<?php
fscanf(STDIN, "%d", $N);
fscanf(STDIN, "%d", $M);

if ($N <= $M) {
    echo $N;
} else {
    echo $M;
}
?>
